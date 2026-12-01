@extends('layouts.app')

@section('content')
    <h1>{{ $document ? __('app.document.edit') : __('app.document.add') }}</h1>

    <form method="POST" action="{{ $document ? route('my-documents.update', $document) : route('my-documents.store') }}"
          enctype="multipart/form-data" class="form glass card">
        @csrf
        @if ($document) @method('PUT') @endif

        <label>{{ __('app.document.title') }}
            <input type="text" name="title" value="{{ old('title', $document->title ?? '') }}" required maxlength="255">
        </label>
        <label>{{ __('app.document.author') }}
            <input type="text" name="author" value="{{ old('author', $document->author ?? '') }}" required maxlength="255">
        </label>
        <label>{{ __('app.document.year') }}
            <input type="number" name="publication_year" value="{{ old('publication_year', $document->publication_year ?? date('Y')) }}"
                   required min="1900" max="{{ date('Y') + 1 }}">
        </label>
        <label>{{ __('app.document.abstract') }}
            <textarea name="abstract" rows="5" required>{{ old('abstract', $document->abstract ?? '') }}</textarea>
        </label>
        <label>{{ __('app.document.category') }}
            <select name="category_id" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $document->category_id ?? null) == $category->id)>{{ $category->name() }}</option>
                @endforeach
            </select>
        </label>
        <label>{{ __('app.document.program') }}
            <select name="study_program_id" required>
                @foreach ($studyPrograms as $program)
                    <option value="{{ $program->id }}" @selected(old('study_program_id', $document->study_program_id ?? null) == $program->id)>{{ $program->name() }}</option>
                @endforeach
            </select>
        </label>
        <label>{{ __('app.document.keywords') }} <span class="hint">{{ __('app.form.keywords_hint') }}</span>
            <input type="text" name="keywords" value="{{ old('keywords', $document->keywords ?? '') }}" maxlength="255">
        </label>
        <label>{{ $document ? __('app.form.replace_pdf') : __('app.form.pdf') }} <span class="hint">{{ __('app.form.pdf_hint') }}</span>
            <input type="file" name="pdf" accept="application/pdf,.pdf" @required(!$document)>
        </label>

        <div class="row">
            <button class="btn btn-primary" type="submit">{{ __('app.form.save') }}</button>
            <a class="btn btn-ghost" href="{{ route('my-documents.index') }}">{{ __('app.form.cancel') }}</a>
        </div>
    </form>
@endsection
