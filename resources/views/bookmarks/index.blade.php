@extends('layouts.app')

@section('content')
    <h1>{{ __('app.documents.favorites_title') }}</h1>

    @forelse ($documents as $document)
        <article class="card glass">
            <h3><a href="{{ route('documents.show', $document) }}">{{ $document->title }}</a></h3>
            <p class="meta">
                <span class="badge">{{ $document->category->name() }}</span>
                <span class="badge">{{ $document->studyProgram->name() }}</span>
                · {{ $document->author }} · {{ $document->publication_year }}
            </p>
            <div class="row">
                <a class="btn" href="{{ route('documents.download', $document) }}">{{ __('app.document.download') }}</a>
                <form method="POST" action="{{ route('bookmarks.toggle', $document) }}">
                    @csrf
                    <button class="btn btn-danger" type="submit">{{ __('app.document.delete') }}</button>
                </form>
            </div>
        </article>
    @empty
        <p class="card glass">{{ __('app.documents.empty_bookmarks') }}</p>
    @endforelse

    @if ($documents->hasPages())
        <nav class="pagination">{{ $documents->links() }}</nav>
    @endif
@endsection
