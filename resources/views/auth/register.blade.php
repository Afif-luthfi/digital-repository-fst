@extends('layouts.app')

@section('content')
    <h1>{{ __('app.auth.register_title') }}</h1>
    <form method="POST" action="{{ route('register') }}" class="form glass card">
        @csrf
        <label>{{ __('app.auth.name') }}
            <input type="text" name="name" value="{{ old('name') }}" required maxlength="255">
        </label>
        <label>{{ __('app.auth.email') }}
            <input type="email" name="email" value="{{ old('email') }}" required maxlength="191">
        </label>
        <label>{{ __('app.auth.password') }} <span class="hint">min. 8</span>
            <input type="password" name="password" required minlength="8">
        </label>
        <label>{{ __('app.auth.password_confirmation') }}
            <input type="password" name="password_confirmation" required minlength="8">
        </label>
        <label>{{ __('app.auth.study_program') }}
            <select name="study_program_id">
                <option value="">—</option>
                @foreach ($studyPrograms as $program)
                    <option value="{{ $program->id }}" @selected(old('study_program_id') == $program->id)>{{ $program->name() }}</option>
                @endforeach
            </select>
        </label>
        <button class="btn btn-primary" type="submit">{{ __('app.auth.submit_register') }}</button>
        <p class="meta">{{ __('app.auth.has_account') }} <a href="{{ route('login') }}">{{ __('app.auth.submit_login') }}</a></p>
    </form>
@endsection
