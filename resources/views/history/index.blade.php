@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>{{ __('app.documents.history_title') }}</h1>
        @if ($histories->total() > 0)
            <form method="POST" action="{{ route('history.clear') }}" data-confirm="{{ __('app.documents.clear_history') }}">
                @csrf @method('DELETE')
                <button class="btn btn-danger" type="submit">{{ __('app.documents.clear_history') }}</button>
            </form>
        @endif
    </div>

    @forelse ($histories as $history)
        <article class="card glass">
            @if ($history->document)
                <h3><a href="{{ route('documents.show', $history->document) }}">{{ $history->document->title }}</a></h3>
                <p class="meta">
                    <span class="badge">{{ $history->document->category->name() }}</span>
                    <span class="badge">{{ $history->document->studyProgram->name() }}</span>
                    · {{ $history->document->author }}
                </p>
            @endif
            <p class="meta">{{ $history->accessed_at->format('Y-m-d H:i') }}</p>
            <form method="POST" action="{{ route('history.destroy', $history) }}">
                @csrf @method('DELETE')
                <button class="btn btn-danger" type="submit">{{ __('app.document.delete') }}</button>
            </form>
        </article>
    @empty
        <p class="card glass">{{ __('app.documents.empty_history') }}</p>
    @endforelse

    @if ($histories->hasPages())
        <nav class="pagination">{{ $histories->links() }}</nav>
    @endif
@endsection
