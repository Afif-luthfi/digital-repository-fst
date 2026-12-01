<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Document $document)
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        // PRD FR-11: one rating per user per document, updatable; comment sanitized via {{ }} escaping
        Review::updateOrCreate(
            ['user_id' => Auth::id(), 'document_id' => $document->id],
            ['rating' => $data['rating'], 'comment' => $data['comment'] ?? null],
        );

        return back()->with('success', __('documents.review_saved'));
    }

    public function destroy(Request $request, Review $review)
    {
        $user = Auth::user();

        if ($user === null || (! $user->isAdmin() && $user->id !== $review->user_id)) {
            abort(403);
        }

        $review->delete();

        return back()->with('success', __('documents.review_deleted'));
    }
}
