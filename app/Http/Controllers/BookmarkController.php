<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function index()
    {
        $documents = Document::whereIn('id', Bookmark::where('user_id', Auth::id())->pluck('document_id'))
            ->with(['category', 'studyProgram'])->latest()->paginate(12);

        return view('bookmarks.index', ['documents' => $documents]);
    }

    public function toggle(Request $request, Document $document)
    {
        $bookmark = Bookmark::where('user_id', Auth::id())->where('document_id', $document->id)->first();

        if ($bookmark !== null) {
            $bookmark->delete();
            $active = false;
        } else {
            Bookmark::create(['user_id' => Auth::id(), 'document_id' => $document->id, 'created_at' => now()]);
            $active = true;
        }

        if ($request->expectsJson()) {
            return response()->json(['bookmarked' => $active]);
        }

        return back()->with('success', $active ? __('documents.bookmark_added') : __('documents.bookmark_removed'));
    }
}
