@extends('layouts.app')

@section('content')
    @php $activeCategory = $filters['category'] ?? ''; @endphp

    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow"><span class="eyebrow-dot" aria-hidden="true"></span>{{ __('app.home.eyebrow') }}</p>
            <h1>{{ __('app.home.hero_title') }}</h1>
            <p class="lead">{{ __('app.catalog.subtitle') }}</p>
            <div class="hero-actions">
                <a class="btn btn-primary btn-lg" href="#katalog">{{ __('app.home.explore') }}</a>
                <a class="btn btn-lg" href="{{ auth()->check() ? route('my-documents.create') : route('register') }}">{{ __('app.document.add') }}</a>
            </div>
        </div>

        <aside class="hero-panel">
            <p class="panel-kicker">{{ __('app.home.panel_kicker') }}</p>
            <form method="GET" action="{{ route('home') }}" class="hero-search" role="search">
                <label for="hero-q" class="panel-label">{{ __('app.catalog.search') }}</label>
                <div class="search-row">
                    <input id="hero-q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('app.catalog.search_placeholder') }}">
                    <button class="btn btn-primary" type="submit">{{ __('app.catalog.search') }}</button>
                </div>
            </form>
            <dl class="panel-stats">
                <div>
                    <dt>{{ __('app.dashboard.total_documents') }}</dt>
                    <dd>{{ number_format($totalDocuments) }}</dd>
                </div>
                <div>
                    <dt>{{ __('app.document.program') }}</dt>
                    <dd>{{ $studyPrograms->count() }}</dd>
                </div>
            </dl>
        </aside>
    </section>

    <section class="bento" aria-label="{{ __('app.home.features') }}">
        <article class="bento-card bento-wide">
            <div class="bento-head">
                <h2>{{ __('app.document.category') }}</h2>
                <span class="meta">{{ $categories->count() }} {{ __('app.home.category_unit') }}</span>
            </div>
            <div class="chips">
                @foreach ($categories as $category)
                    <a class="chip{{ $activeCategory === $category->slug ? ' chip-active' : '' }}" href="{{ route('home', ['category' => $category->slug]) }}#katalog">{{ $category->name() }}</a>
                @endforeach
            </div>
        </article>

        <article class="bento-card">
            <p class="stat-value">{{ number_format($totalDocuments) }}</p>
            <p class="stat-label">{{ __('app.dashboard.total_documents') }}</p>
        </article>

        <article class="bento-card">
            <p class="stat-value">{{ $studyPrograms->count() }}</p>
            <p class="stat-label">{{ __('app.document.program') }}</p>
        </article>

        <article class="bento-card bento-wide bento-accent">
            <h2>{{ __('app.home.upload_prompt') }}</h2>
            <p>{{ __('app.home.upload_desc') }}</p>
            <div>
                <a class="btn btn-primary" href="{{ auth()->check() ? route('my-documents.create') : route('register') }}">{{ __('app.document.add') }}</a>
            </div>
        </article>
    </section>

    <section id="katalog" class="catalog">
        <div class="section-head">
            <h2>{{ __('app.home.catalog_heading') }}</h2>
            <p class="count">{{ __('app.catalog.showing', ['from' => $documents->firstItem() ?? 0, 'to' => $documents->lastItem() ?? 0, 'total' => $documents->total()]) }}</p>
        </div>

        <form method="GET" action="{{ route('home') }}" class="filters">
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
    </section>
@endsection
