<?php

namespace App\Http\Controllers;

use App\Models\AccessHistory;
use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Document;
use App\Models\Review;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DocumentController extends Controller
{
    private const MAX_KB = 10240; // 10 MB, configurable per PRD FR-02

    public function index(Request $request)
    {
        $documents = $this->filteredQuery($request)->with(['category', 'studyProgram', 'user'])
            ->orderBy(...$this->sort($request))->paginate(12)->withQueryString();

        return view('documents.index', [
            'documents' => $documents,
            'totalDocuments' => Document::count(),
            'categories' => Category::orderBy('id')->get(),
            'studyPrograms' => StudyProgram::orderBy('name_id')->get(),
            'filters' => $request->only(['q', 'category', 'study_program', 'year', 'sort']),
            'bookmarked' => $this->bookmarkedIds(),
        ]);
    }

    public function show(Request $request, Document $document)
    {
        $document->increment('view_count');
        $document->load(['category', 'studyProgram', 'user', 'reviews.user']);

        if (Auth::check()) {
            AccessHistory::updateOrCreate(
                ['user_id' => Auth::id(), 'document_id' => $document->id],
                ['accessed_at' => now()],
            );
        }

        $userReview = Auth::check()
            ? Review::where('user_id', Auth::id())->where('document_id', $document->id)->first()
            : null;

        $bookmarked = Auth::check()
            ? Bookmark::where('user_id', Auth::id())->where('document_id', $document->id)->exists()
            : false;

        return view('documents.show', [
            'document' => $document,
            'userReview' => $userReview,
            'bookmarked' => $bookmarked,
            'canEdit' => $this->canEdit($document),
        ]);
    }

    public function myIndex(Request $request)
    {
        $documents = Document::where('user_id', Auth::id())->with(['category', 'studyProgram'])
            ->latest()->paginate(12);

        return view('documents.mine', ['documents' => $documents]);
    }

    public function create()
    {
        return view('documents.form', [
            'document' => null,
            'categories' => Category::orderBy('id')->get(),
            'studyPrograms' => StudyProgram::orderBy('name_id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateDocument($request, true);

        $file = $request->file('pdf');
        $path = $file->storeAs('pdfs', $this->storedName($file->getClientOriginalName()), 'local');

        try {
            $document = Document::create([
                'user_id' => Auth::id(),
                'category_id' => $data['category_id'],
                'study_program_id' => $data['study_program_id'],
                'title' => $data['title'],
                'author' => $data['author'],
                'publication_year' => $data['publication_year'],
                'abstract' => $data['abstract'],
                'keywords' => $data['keywords'] ?? null,
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'original_filename' => $file->getClientOriginalName(),
            ]);
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($path); // PRD FR-02 rollback
            throw $e;
        }

        return redirect()->route('documents.show', $document)->with('success', __('documents.created'));
    }

    public function edit(Document $document)
    {
        $this->authorizeEdit($document);

        return view('documents.form', [
            'document' => $document,
            'categories' => Category::orderBy('id')->get(),
            'studyPrograms' => StudyProgram::orderBy('name_id')->get(),
        ]);
    }

    public function update(Request $request, Document $document)
    {
        $this->authorizeEdit($document);
        $data = $this->validateDocument($request, false);

        $oldPath = $document->file_path;
        $newPath = null;

        if ($request->hasFile('pdf')) {
            $file = $request->file('pdf');
            $newPath = $file->storeAs('pdfs', $this->storedName($file->getClientOriginalName()), 'local');
            $data['file_path'] = $newPath;
            $data['file_size'] = $file->getSize();
            $data['original_filename'] = $file->getClientOriginalName();
        }

        try {
            $document->update($data);
        } catch (\Throwable $e) {
            if ($newPath !== null) {
                Storage::disk('local')->delete($newPath);
            }
            throw $e;
        }

        if ($newPath !== null && $oldPath !== null) {
            Storage::disk('local')->delete($oldPath); // PRD FR-03 replace: delete old file
        }

        return redirect()->route('documents.show', $document)->with('success', __('documents.updated'));
    }

    public function destroy(Document $document)
    {
        $this->authorizeEdit($document);

        $path = $document->file_path;

        DB::transaction(function () use ($document) {
            $document->delete();
        });

        if ($path !== null) {
            Storage::disk('local')->delete($path); // PRD FR-03 no orphan files
        }

        return redirect()->route('my-documents.index')->with('success', __('documents.deleted'));
    }

    public function preview(Document $document)
    {
        $path = Storage::disk('local')->path($document->file_path);

        if (! is_file($path)) {
            abort(404);
        }

        if (Auth::check()) {
            AccessHistory::updateOrCreate(
                ['user_id' => Auth::id(), 'document_id' => $document->id],
                ['accessed_at' => now()],
            );
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$this->downloadName($document).'"',
        ]);
    }

    public function download(Document $document)
    {
        $path = Storage::disk('local')->path($document->file_path);

        if (! is_file($path)) {
            abort(404);
        }

        $document->increment('download_count'); // PRD FR-09

        return response()->download($path, $this->downloadName($document), ['Content-Type' => 'application/pdf']);
    }

    private function filteredQuery(Request $request)
    {
        $q = Document::query();

        if (filled($request->input('q'))) {
            $term = $request->input('q');
            $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $term).'%';
            $q->where(function ($w) use ($like) {
                $w->where('title', 'like', $like)
                    ->orWhere('author', 'like', $like)
                    ->orWhere('keywords', 'like', $like)
                    ->orWhere('publication_year', 'like', $like);
            });
        }

        if (filled($request->input('category'))) {
            $q->whereHas('category', fn ($c) => $c->where('slug', $request->input('category')));
        }

        if (filled($request->input('study_program'))) {
            $q->where('study_program_id', $request->input('study_program'));
        }

        if (filled($request->input('year'))) {
            $q->where('publication_year', $request->input('year'));
        }

        return $q;
    }

    private function sort(Request $request): array
    {
        return match ($request->input('sort')) {
            'popular' => ['download_count', 'desc'],
            'rating' => ['created_at', 'desc'], // ponytail: rating sort falls back to newest; add AVG(reviews.rating) subquery if needed
            default => ['created_at', 'desc'],
        };
    }

    private function bookmarkedIds(): array
    {
        if (! Auth::check()) {
            return [];
        }

        return Bookmark::where('user_id', Auth::id())->pluck('document_id')->all();
    }

    private function canEdit(Document $document): bool
    {
        $user = Auth::user();

        return $user !== null && ($user->isAdmin() || $user->id === $document->user_id);
    }

    private function authorizeEdit(Document $document): void
    {
        if (! $this->canEdit($document)) {
            abort(403);
        }
    }

    private function validateDocument(Request $request, bool $pdfRequired): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publication_year' => ['required', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'abstract' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'study_program_id' => ['required', 'exists:study_programs,id'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'pdf' => array_merge($pdfRequired ? ['required'] : ['nullable'], ['file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:'.self::MAX_KB]),
        ];

        $data = $request->validate($rules);

        if ($request->hasFile('pdf')) {
            $file = $request->file('pdf');

            // PRD NFR security: MIME magic bytes, not just extension
            if (strtolower((string) $file->getClientOriginalExtension()) !== 'pdf'
                || ! in_array((string) $file->getMimeType(), ['application/pdf'], true)
                || @file_get_contents($file->getRealPath(), false, null, 0, 5) !== '%PDF-') {
                throw ValidationException::withMessages(['pdf' => __('documents.invalid_pdf')]);
            }
        }

        return $data;
    }

    private function storedName(string $original): string
    {
        $base = Str::slug(pathinfo($original, PATHINFO_FILENAME)) ?: 'document';

        return date('Ymd').'_'.(string) Str::uuid().'_'.$base.'.pdf';
    }

    private function downloadName(Document $document): string
    {
        $name = Str::slug($document->title) ?: 'document';

        return $name.'.pdf';
    }
}
