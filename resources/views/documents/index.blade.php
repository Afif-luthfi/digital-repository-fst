@extends('layouts.app')

@section('content')
    <section class="hero card glass">
        <h1>{{ __('app.catalog.title') }}</h1>
        <p class="meta">{{ __('app.catalog.subtitle') }}</p>
    </section>

    <form method="GET" action="{{ route('home') }}" class="filters glass">
        <div class="filters-grid">
            <label class="filters-search">{{ __('app.catalog.search') }}
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('app.catalog.search_placeholder') }}">
            </label>
            <label>{{ __('app.document.category') }}
                <select name="category">
                    <option value="">{{ __('app.catalog.all_categories') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name() }}</option>
                    @endforeach
                </select>
            </label>
            <label>{{ __('app.document.program') }}
                <select name="study_program">
                    <option value="">{{ __('app.catalog.all_programs') }}</option>
                    @foreach ($studyPrograms as $program)
                        <option value="{{ $program->id }}" @selected((string) ($filters['study_program'] ?? '') === (string) $program->id)>{{ $program->name() }}</option>
                    @endforeach
                </select>
            </label>
            <label>{{ __('app.document.year') }}
                <input type="number" name="year" value="{{ $filters['year'] ?? '' }}" min="1900" max="{{ date('Y') + 1 }}" placeholder="{{ __('app.catalog.all_years') }}">
            </label>
            <label>{{ __('app.catalog.sort') }}
                <select name="sort">
                    <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>{{ __('app.catalog.sort_newest') }}</option>
                    <option value="popular" @selected(($filters['sort'] ?? '') === 'popular')>{{ __('app.catalog.sort_popular') }}</option>
                    <option value="rating" @selected(($filters['sort'] ?? '') === 'rating')>{{ __('app.catalog.sort_rating') }}</option>
                </select>
            </label>
        </div>
        <div class="filters-actions">
            <button class="btn btn-primary" type="submit">{{ __('app.catalog.search') }}</button>
            <a class="btn btn-ghost" href="{{ route('home') }}">{{ __('app.catalog.reset') }}</a>
        </div>
    </form>

    <p class="count">
        {{ __('app.catalog.showing', ['from' => $documents->firstItem() ?? 0, 'to' => $documents->lastItem() ?? 0, 'total' => $documents->total()]) }}
    </p>

    <div class="grid">
        @forelse ($documents as $document)
            <article class="card glass interactive">
                <h3><a href="{{ route('documents.show', $document) }}">{{ $document->title }}</a></h3>
                <p class="meta">
                    <span class="badge">{{ $document->category->name() }}</span>
                    <span class="badge">{{ $document->studyProgram->name() }}</span>
                </p>
                <p class="meta">{{ $document->author }} · {{ $document->publication_year }}</p>
                <p>{{ \Illuminate\Support\Str::limit($document->abstract, 140) }}</p>
                <p class="meta">
                    {{ __('app.document.downloads') }}: {{ $document->download_count }} ·
                    {{ __('app.document.views') }}: {{ $document->view_count }}
                </p>
                <div class="row">
                    <a class="btn btn-ghost" href="{{ route('documents.show', $document) }}">{{ __('app.document.preview') }}</a>
                    <a class="btn btn-ghost" href="{{ route('documents.download', $document) }}">{{ __('app.document.download') }}</a>
                    @auth
                        <form method="POST" action="{{ route('bookmarks.toggle', $document) }}">
                            @csrf
                            <button class="btn" type="submit">{{ in_array($document->id, $bookmarked) ? __('app.document.unbookmark') : __('app.document.bookmark') }}</button>
                        </form>
                    @endauth
                </div>
            </article>
        @empty
            <p class="card glass">{{ __('app.catalog.empty') }}</p>
        @endforelse
    </div>

    @if ($documents->hasPages())
        <nav class="pagination" aria-label="Pagination">{{ $documents->links() }}</nav>
    @endif
@endsection
