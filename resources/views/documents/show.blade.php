@extends('layouts.app')

@section('content')
    @php
        $ratingCount = $document->reviews->count();
        $ratingAvg = $ratingCount ? round($document->reviews->avg('rating'), 2) : 0;
    @endphp

    <a href="{{ route('home') }}">← {{ __('app.nav.home') }}</a>

    <div class="card glass" style="margin-top:var(--space-4)">
        <h1>{{ $document->title }}</h1>
        <p class="meta">
            <span class="badge">{{ $document->category->name() }}</span>
            <span class="badge">{{ $document->studyProgram->name() }}</span>
            <span class="badge">{{ $document->publication_year }}</span>
        </p>
        <p><strong>{{ __('app.document.author') }}:</strong> {{ $document->author }}</p>
        <p><strong>{{ __('app.document.keywords') }}:</strong> {{ $document->keywords ?: '—' }}</p>
        @if ($document->user)
            <p class="meta">{{ __('app.document.uploaded_by') }}: {{ $document->user->name }}</p>
        @endif
        <p class="meta">
            {{ __('app.document.downloads') }}: {{ $document->download_count }} ·
            {{ __('app.document.views') }}: {{ $document->view_count }} ·
            {{ __('app.document.rating') }}:
            <span class="stars">★</span> {{ $ratingCount ? __('app.document.rating_avg', ['avg' => $ratingAvg, 'count' => $ratingCount]) : __('app.document.no_rating') }}
        </p>
        <h2>{{ __('app.document.abstract') }}</h2>
        <p>{{ $document->abstract }}</p>

        <div class="row">
            <a class="btn btn-primary" href="{{ route('documents.download', $document) }}">{{ __('app.document.download') }}</a>
            @auth
                <form method="POST" action="{{ route('bookmarks.toggle', $document) }}">
                    @csrf
                    <button class="btn" type="submit">{{ $bookmarked ? __('app.document.unbookmark') : __('app.document.bookmark') }}</button>
                </form>
            @endauth
            @if ($canEdit)
                <a class="btn" href="{{ route('my-documents.edit', $document) }}">{{ __('app.document.edit') }}</a>
                <form method="POST" action="{{ route('my-documents.destroy', $document) }}" data-confirm="{{ __('app.document.confirm_delete') }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" type="submit">{{ __('app.document.delete') }}</button>
                </form>
            @endif
        </div>
    </div>

    <div class="card glass">
        <h2>{{ __('app.document.preview') }}</h2>
        <iframe class="pdf-frame" src="{{ route('documents.preview', $document) }}" title="{{ $document->title }}"></iframe>
    </div>

    <div class="card glass">
        <h2>{{ __('app.document.reviews') }}</h2>

        @auth
            <form method="POST" action="{{ route('reviews.store', $document) }}" class="form">
                @csrf
                <label>{{ __('app.document.rating') }}
                    <select name="rating" required>
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" @selected($userReview && $userReview->rating === $i)>{{ $i }}</option>
                        @endfor
                    </select>
                </label>
                <label>{{ __('app.document.comment') }}
                    <textarea name="comment" rows="3" maxlength="2000">{{ $userReview->comment ?? '' }}</textarea>
                </label>
                <button class="btn btn-primary" type="submit">{{ __('app.document.submit_review') }}</button>
            </form>
        @else
            <p class="meta"><a href="{{ route('login') }}">{{ __('app.nav.login') }}</a></p>
        @endauth

        @foreach ($document->reviews->sortByDesc('created_at') as $review)
            <div class="review">
                <p class="meta">
                    <strong>{{ $review->user->name ?? '—' }}</strong>
                    <span class="stars">@for ($i = 1; $i <= 5; $i++){{ $i <= $review->rating ? '★' : '☆' }}@endfor</span>
                    · {{ $review->created_at->format('Y-m-d H:i') }}
                </p>
                @if ($review->comment)
                    <p>{{ $review->comment }}</p>{{-- XSS-safe: Blade escaping, PRD FR-11 --}}
                @endif
                @if (auth()->user() && (auth()->user()->isAdmin() || auth()->id() === $review->user_id))
                    <form method="POST" action="{{ route('reviews.destroy', $review) }}" data-confirm="{{ __('app.admin.confirm_delete') }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" type="submit">{{ __('app.document.delete') }}</button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
@endsection
