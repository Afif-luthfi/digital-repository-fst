@extends('layouts.app')

@section('content')
    <div class="row">
        <a class="btn" href="{{ route('dashboard') }}">← {{ __('app.admin.title') }}</a>
    </div>
    <h1>{{ __('app.admin.documents') }}</h1>

    <div class="table-wrap glass card">
        <table>
            <thead>
                <tr>
                    <th>{{ __('app.document.title') }}</th>
                    <th>{{ __('app.document.author') }}</th>
                    <th>{{ __('app.document.category') }}</th>
                    <th>{{ __('app.document.program') }}</th>
                    <th>{{ __('app.document.uploaded_by') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($documents as $document)
                    <tr>
                        <td><a href="{{ route('documents.show', $document) }}">{{ $document->title }}</a></td>
                        <td>{{ $document->author }}</td>
                        <td>{{ $document->category->name() }}</td>
                        <td>{{ $document->studyProgram->name() }}</td>
                        <td>{{ $document->user->name ?? '—' }}</td>
                        <td class="row">
                            <a class="btn" href="{{ route('my-documents.edit', $document) }}">{{ __('app.document.edit') }}</a>
                            <form method="POST" action="{{ route('admin.documents.destroy', $document) }}" data-confirm="{{ __('app.document.confirm_delete') }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger" type="submit">{{ __('app.document.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($documents->hasPages())<nav class="pagination">{{ $documents->links() }}</nav>@endif
@endsection
