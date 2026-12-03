@php
    $navItems = [
        ['href' => route('home'), 'label' => __('app.nav.home'), 'active' => request()->routeIs('home'), 'icon' => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/>'],
    ];

    if (auth()->check()) {
        $navItems[] = ['href' => route('my-documents.index'), 'label' => __('app.nav.my_documents'), 'active' => request()->routeIs('my-documents.*'), 'icon' => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6"/>'];
        $navItems[] = ['href' => route('bookmarks.index'), 'label' => __('app.nav.bookmarks'), 'active' => request()->routeIs('bookmarks.*'), 'icon' => '<path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>'];
        $navItems[] = ['href' => route('history.index'), 'label' => __('app.nav.history'), 'active' => request()->routeIs('history.*'), 'icon' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'];
        $navItems[] = ['href' => route('dashboard'), 'label' => __('app.nav.dashboard'), 'active' => request()->routeIs('dashboard'), 'icon' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/>'];
        if (auth()->user()->isAdmin()) {
            $navItems[] = ['href' => route('admin.dashboard'), 'label' => __('app.nav.admin'), 'active' => request()->routeIs('admin.*'), 'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>'];
        }
    }
@endphp

<nav class="navbar" aria-label="Utama">
    <div class="nav-inner">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark" aria-hidden="true">
                <svg class="brand-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </span>
            <span class="brand-text">FST <span class="brand-sub">Digital Repository</span></span>
        </a>

        <div class="nav-links">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}" class="nav-link{{ $item['active'] ? ' nav-active' : '' }}" aria-current="{{ $item['active'] ? 'page' : 'false' }}">
                    <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $item['icon'] !!}</svg>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>

        <div class="nav-actions">
            <div class="lang-switch" role="group" aria-label="{{ __('app.language') }}">
                @foreach (['id', 'en'] as $locale)
                    <a href="{{ route('locale.set', $locale) }}" class="lang-btn{{ app()->getLocale() === $locale ? ' lang-active' : '' }}" hreflang="{{ $locale }}">{{ strtoupper($locale) }}</a>
                @endforeach
            </div>
            @auth
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="btn btn-ghost" type="submit">{{ __('app.nav.logout') }}</button>
                </form>
            @else
                <a class="btn btn-ghost" href="{{ route('login') }}">{{ __('app.nav.login') }}</a>
                <a class="btn btn-primary" href="{{ route('register') }}">{{ __('app.nav.register') }}</a>
            @endauth
        </div>

        <button class="icon-btn nav-toggle" type="button" aria-expanded="false" aria-controls="mobile-nav" aria-label="{{ __('app.nav.menu') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>
</nav>

<div id="mobile-nav" class="mobile-panel">
    <div class="mobile-head">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark" aria-hidden="true">
                <svg class="brand-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </span>
            <span class="brand-text">FST <span class="brand-sub">Digital Repository</span></span>
        </a>
        <button class="icon-btn nav-close" type="button" aria-label="{{ __('app.nav.close_menu') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
    </div>

    <div class="mobile-links">
        @foreach ($navItems as $item)
            <a href="{{ $item['href'] }}" class="nav-link{{ $item['active'] ? ' nav-active' : '' }}" aria-current="{{ $item['active'] ? 'page' : 'false' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $item['icon'] !!}</svg>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>

    <div class="mobile-foot">
        <div class="lang-switch" role="group" aria-label="{{ __('app.language') }}">
            @foreach (['id', 'en'] as $locale)
                <a href="{{ route('locale.set', $locale) }}" class="lang-btn{{ app()->getLocale() === $locale ? ' lang-active' : '' }}" hreflang="{{ $locale }}">{{ strtoupper($locale) }}</a>
            @endforeach
        </div>
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-ghost" type="submit">{{ __('app.nav.logout') }}</button>
            </form>
        @else
            <a class="btn btn-ghost" href="{{ route('login') }}">{{ __('app.nav.login') }}</a>
            <a class="btn btn-primary" href="{{ route('register') }}">{{ __('app.nav.register') }}</a>
        @endauth
    </div>
</div>

<script>
    (function () {
        var toggle = document.querySelector('.nav-toggle');
        var closeBtn = document.querySelector('.nav-close');
        if (!toggle || !closeBtn) return;

        function setOpen(open) {
            document.body.classList.toggle('nav-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            (open ? closeBtn : toggle).focus();
        }

        toggle.addEventListener('click', function () { setOpen(true); });
        closeBtn.addEventListener('click', function () { setOpen(false); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && document.body.classList.contains('nav-open')) setOpen(false);
        });
    })();
</script>
