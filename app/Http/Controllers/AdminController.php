<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document;
use App\Models\Review;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $isAdmin = Auth::user()->isAdmin();

        $stats = [
            'total_documents' => Document::count(),
            'total_users' => User::count(),
            'total_downloads' => (int) Document::sum('download_count'),
            'new_this_month' => Document::where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        $perCategory = Category::leftJoin('documents', 'documents.category_id', '=', 'categories.id')
            ->selectRaw('categories.id, categories.name_id, categories.name_en, COUNT(documents.id) as total')
            ->groupBy('categories.id', 'categories.name_id', 'categories.name_en')
            ->orderBy('categories.id')->get();

        $perProgram = StudyProgram::leftJoin('documents', 'documents.study_program_id', '=', 'study_programs.id')
            ->selectRaw('study_programs.id, study_programs.name_id, study_programs.name_en, COUNT(documents.id) as total')
            ->groupBy('study_programs.id', 'study_programs.name_id', 'study_programs.name_en')
            ->orderBy('study_programs.id')->get();

        return view('dashboard', compact('stats', 'perCategory', 'perProgram', 'isAdmin'));
    }

    public function documents()
    {
        $documents = Document::with(['category', 'studyProgram', 'user'])->latest()->paginate(12);

        return view('admin.documents', ['documents' => $documents]);
    }

    public function destroyDocument(Document $document)
    {
        $path = $document->file_path;
        $document->delete();

        if ($path !== null) {
            Storage::disk('local')->delete($path);
        }

        return back()->with('success', __('documents.deleted'));
    }

    public function users()
    {
        $users = User::with('studyProgram')->orderBy('id')->paginate(12);

        return view('admin.users', ['users' => $users]);
    }

    public function updateUserRole(Request $request, User $user)
    {
        $data = $request->validate(['role' => ['required', 'in:admin,user']]);
        $user->update(['role' => $data['role']]);

        return back()->with('success', __('admin.role_updated'));
    }

    public function toggleUserActive(User $user)
    {
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', __('admin.status_updated'));
    }

    public function masterData()
    {
        return view('admin.master-data', [
            'categories' => Category::orderBy('id')->get(),
            'studyPrograms' => StudyProgram::orderBy('id')->get(),
        ]);
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'max:100', 'unique:categories,slug'],
            'name_id' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
        ]);
        Category::create($data);

        return back()->with('success', __('admin.saved'));
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate([
            'name_id' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
        ]);
        $category->update($data);

        return back()->with('success', __('admin.saved'));
    }

    public function destroyCategory(Category $category)
    {
        if (Document::where('category_id', $category->id)->exists()) {
            return back()->withErrors(['category' => __('admin.category_in_use')]);
        }

        $category->delete();

        return back()->with('success', __('admin.deleted'));
    }

    public function storeStudyProgram(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:study_programs,code'],
            'name_id' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
        ]);
        StudyProgram::create($data + ['created_at' => now()]);

        return back()->with('success', __('admin.saved'));
    }

    public function updateStudyProgram(Request $request, StudyProgram $studyProgram)
    {
        $data = $request->validate([
            'name_id' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
        ]);
        $studyProgram->update($data);

        return back()->with('success', __('admin.saved'));
    }

    public function destroyStudyProgram(StudyProgram $studyProgram)
    {
        if (Document::where('study_program_id', $studyProgram->id)->exists()
            || User::where('study_program_id', $studyProgram->id)->exists()) {
            return back()->withErrors(['study_program' => __('admin.study_program_in_use')]);
        }

        $studyProgram->delete();

        return back()->with('success', __('admin.deleted'));
    }

    public function deleteReview(Review $review)
    {
        $review->delete();

        return back()->with('success', __('documents.review_deleted'));
    }
}
