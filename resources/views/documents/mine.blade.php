@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>{{ __('app.documents.mine_title') }}</h1>
        <a class="btn btn-primary" href="{{ route('my-documents.create') }}">{{ __('app.document.add') }}</a>
    </div>

    @forelse ($documents as $document)
        <article class="card glass">
            <h3><a href="{{ route('documents.show', $document) }}">{{ $document->title }}</a></h3>
            <p class="meta">
                <span class="badge">{{ $document->category->name() }}</span>
                <span class="badge">{{ $document->studyProgram->name() }}</span>
                · {{ $document->author }} · {{ $document->publication_year }}
            </p>
            <div class="row">
                <a class="btn" href="{{ route('my-documents.edit', $document) }}">{{ __('app.document.edit') }}</a>
                <form method="POST" action="{{ route('my-documents.destroy', $document) }}" data-confirm="{{ __('app.document.confirm_delete') }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" type="submit">{{ __('app.document.delete') }}</button>
                </form>
            </div>
        </article>
    @empty
        <p class="card glass">{{ __('app.documents.empty_mine') }}</p>
    @endforelse

    @if ($documents->hasPages())
        <nav class="pagination">{{ $documents->links() }}</nav>
    @endif
@endsection
