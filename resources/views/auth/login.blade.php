@extends('layouts.app')

@section('content')
    <h1>{{ __('app.auth.login_title') }}</h1>
    <form method="POST" action="{{ route('login') }}" class="form glass card">
        @csrf
        <label>{{ __('app.auth.email') }}
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </label>
        <label>{{ __('app.auth.password') }}
            <input type="password" name="password" required>
        </label>
        <label class="row"><input type="checkbox" name="remember" value="1"> {{ __('app.auth.remember') }}</label>
        <button class="btn btn-primary" type="submit">{{ __('app.auth.submit_login') }}</button>
        <p class="meta">{{ __('app.auth.no_account') }} <a href="{{ route('register') }}">{{ __('app.nav.register') }}</a></p>
    </form>
@endsection
