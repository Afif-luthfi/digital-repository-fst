<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }} — FST</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>@include('partials.liquid-glass-css')</style>
</head>
<body>
    <a class="skip-link" href="#main">{{ __('app.skip_to_content') }}</a>
    <div class="app">
        @include('partials.navbar')
        <main id="main" class="container">
            @if (session('success'))
                <div class="glass toast toast-success" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="glass toast toast-error" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
        @include('partials.footer')
    </div>
    <script>
        document.querySelectorAll('[data-confirm]').forEach(function (el) {
            el.addEventListener('submit', function (e) {
                if (!confirm(el.getAttribute('data-confirm'))) { e.preventDefault(); }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
