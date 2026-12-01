<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }} — FST</title>
    <style>@include('partials.liquid-glass-css')</style>
</head>
<body>
    <div class="app">
        @include('partials.navbar')
        <main class="container">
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
        <footer class="footer glass">{{ config('app.name') }} · Fakultas Sains dan Teknologi</footer>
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
