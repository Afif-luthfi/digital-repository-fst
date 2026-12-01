<?php

namespace App\Http\Controllers;

use App\Models\AccessHistory;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        $histories = AccessHistory::with(['document.category', 'document.studyProgram'])
            ->where('user_id', Auth::id())->orderByDesc('accessed_at')->paginate(12);

        return view('history.index', ['histories' => $histories]);
    }

    public function clear()
    {
        AccessHistory::where('user_id', Auth::id())->delete();

        return back()->with('success', __('documents.history_cleared'));
    }

    public function destroy(AccessHistory $history)
    {
        if ($history->user_id !== Auth::id()) {
            abort(403);
        }

        $history->delete();

        return back()->with('success', __('documents.history_deleted'));
    }
}
