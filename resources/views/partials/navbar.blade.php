<nav class="navbar" aria-label="Utama">
    <a href="{{ route('home') }}" class="brand">
        <svg class="brand-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l3 3 3-3h5a2 2 0 0 1 2 2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
        <span class="brand-text">FST <span class="brand-sub">Digital Repository</span></span>
    </a>

    <button class="nav-toggle" aria-expanded="false" aria-controls="mobile-nav" aria-label="Buka menu navigasi">
        <svg class="nav-toggle-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" x2="20" y1="12" y2="12"></line><line x1="4" x2="20" y1="6" y2="6"></line><line x1="4" x2="20" y1="18" y2="18"></line></svg>
        <span class="sr-only">Menu</span>
    </button>

    <div class="nav-links">
        @php $activeHome = request()->routeIs('home'); @endphp
        <a href="{{ route('home') }}" class="nav-link{{ $activeHome ? ' nav-active' : '' }}" aria-current="{{ $activeHome ? 'page' : 'false' }}">
            <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="M12 5l7 7-7 7"></path></svg>
            <span>{{ __('app.nav.home') }}</span>
        </a>
        @auth
            @php $activeMyDocs = request()->routeIs('my-documents.index'); @endphp
            <a href="{{ route('my-documents.index') }}" class="nav-link{{ $activeMyDocs ? ' nav-active' : '' }}" aria-current="{{ $activeMyDocs ? 'page' : 'false' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                <span>{{ __('app.nav.my_documents') }}</span>
            </a>
            @php $activeBookmarks = request()->routeIs('bookmarks.index'); @endphp
            <a href="{{ route('bookmarks.index') }}" class="nav-link{{ $activeBookmarks ? ' nav-active' : '' }}" aria-current="{{ $activeBookmarks ? 'page' : 'false' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path></svg>
                <span>{{ __('app.nav.bookmarks') }}</span>
            </a>
            @php $activeHistory = request()->routeIs('history.index'); @endphp
            <a href="{{ route('history.index') }}" class="nav-link{{ $activeHistory ? ' nav-active' : '' }}" aria-current="{{ $activeHistory ? 'page' : 'false' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span>{{ __('app.nav.history') }}</span>
            </a>
            @php $activeDashboard = request()->routeIs('dashboard'); @endphp
            <a href="{{ route('dashboard') }}" class="nav-link{{ $activeDashboard ? ' nav-active' : '' }}" aria-current="{{ $activeDashboard ? 'page' : 'false' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1" ry="1"></rect><rect x="14" y="3" width="7" height="7" rx="1" ry="1"></rect><rect x="14" y="14" width="7" height="7" rx="1" ry="1"></rect><rect x="3" y="14" width="7" height="7" rx="1" ry="1"></rect></svg>
                <span>{{ __('app.nav.dashboard') }}</span>
            </a>
            @if (auth()->user()->isAdmin())
                @php $activeAdmin = request()->routeIs('admin.dashboard'); @endphp
                <a href="{{ route('admin.dashboard') }}" class="nav-link{{ $activeAdmin ? ' nav-active' : '' }}" aria-current="{{ $activeAdmin ? 'page' : 'false' }}">
                    <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    <span>{{ __('app.nav.admin') }}</span>
                </a>
            @endif
        @endauth
    </div>

    <div class="nav-actions">
        <div class="lang-switch" aria-label="{{ __('app.language') }}">
            @php $localeId = app()->getLocale() === 'id'; $localeEn = app()->getLocale() === 'en'; @endphp
            <a href="{{ route('locale.set', 'id') }}" class="lang-btn{{ $localeId ? ' lang-active' : '' }}">ID</a>
            <a href="{{ route('locale.set', 'en') }}" class="lang-btn{{ $localeEn ? ' lang-active' : '' }}">EN</a>
        </div>
        @auth
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button class="btn btn-ghost nav-logout" type="submit">{{ __('app.nav.logout') }}</button>
            </form>
        @else
            <a class="btn btn-ghost nav-login" href="{{ route('login') }}">{{ __('app.nav.login') }}</a>
            <a class="btn btn-primary nav-register" href="{{ route('register') }}">{{ __('app.nav.register') }}</a>
        @endauth
    </div>

    <!-- Mobile panel -->
    <div id="mobile-nav" class="fixed inset-0 z-30 flex flex-col bg-[var(--color-card)] p-6 border-l border-[var(--color-border)] transform translate-x-full transition-transform duration-220 ease-in-out overflow-y-auto" aria-label="Menu seluler">
        <div class="flex items-center gap-2 mb-6">
            <button class="nav-close md:hidden w-10 h-10 rounded border border-[var(--color-border)] flex items-center justify-center text-[var(--color-foreground)]" aria-label="Tutup menu">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
            <a href="{{ route('home') }}" class="brand">
                <svg class="brand-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l3 3 3-3h5a2 2 0 0 1 2 2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                <span class="brand-text">FST <span class="brand-sub">Digital Repository</span></span>
            </a>
        </div>

        <div class="space-y-1">
            @php $activeHome = request()->routeIs('home'); @endphp
            <a href="{{ route('home') }}" class="nav-link{{ $activeHome ? ' nav-active' : '' }}" aria-current="{{ $activeHome ? 'page' : 'false' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="M12 5l7 7-7 7"></path></svg>
                <span>{{ __('app.nav.home') }}</span>
            </a>
            @auth
                @php $activeMyDocs = request()->routeIs('my-documents.index'); @endphp
                <a href="{{ route('my-documents.index') }}" class="nav-link{{ $activeMyDocs ? ' nav-active' : '' }}" aria-current="{{ $activeMyDocs ? 'page' : 'false' }}">
                    <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                    <span>{{ __('app.nav.my_documents') }}</span>
                </a>
                @php $activeBookmarks = request()->routeIs('bookmarks.index'); @endphp
                <a href="{{ route('bookmarks.index') }}" class="nav-link{{ $activeBookmarks ? ' nav-active' : '' }}" aria-current="{{ $activeBookmarks ? 'page' : 'false' }}">
                    <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path></svg>
                    <span>{{ __('app.nav.bookmarks') }}</span>
                </a>
                @php $activeHistory = request()->routeIs('history.index'); @endphp
                <a href="{{ route('history.index') }}" class="nav-link{{ $activeHistory ? ' nav-active' : '' }}" aria-current="{{ $activeHistory ? 'page' : 'false' }}">
                    <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    <span>{{ __('app.nav.history') }}</span>
                </a>
                @php $activeDashboard = request()->routeIs('dashboard'); @endphp
                <a href="{{ route('dashboard') }}" class="nav-link{{ $activeDashboard ? ' nav-active' : '' }}" aria-current="{{ $activeDashboard ? 'page' : 'false' }}">
                    <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1" ry="1"></rect><rect x="14" y="3" width="7" height="7" rx="1" ry="1"></rect><rect x="14" y="14" width="7" height="7" rx="1" ry="1"></rect><rect x="3" y="14" width="7" height="7" rx="1" ry="1"></rect></svg>
                    <span>{{ __('app.nav.dashboard') }}</span>
                </a>
                @if (auth()->user()->isAdmin())
                    @php $activeAdmin = request()->routeIs('admin.dashboard'); @endphp
                    <a href="{{ route('admin.dashboard') }}" class="nav-link{{ $activeAdmin ? ' nav-active' : '' }}" aria-current="{{ $activeAdmin ? 'page' : 'false' }}">
                        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        <span>{{ __('app.nav.admin') }}</span>
                    </a>
                @endif
            @endauth
        </div>

        <div class="mt-6 pt-4 border-t border-[var(--color-border)]">
            <div class="lang-switch mx-auto w-fit mb-4" aria-label="{{ __('app.language') }}">
                @php $localeId = app()->getLocale() === 'id'; $localeEn = app()->getLocale() === 'en'; @endphp
                <a href="{{ route('locale.set', 'id') }}" class="lang-btn{{ $localeId ? ' lang-active' : '' }}">ID</a>
                <a href="{{ route('locale.set', 'en') }}" class="lang-btn{{ $localeEn ? ' lang-active' : '' }}">EN</a>
            </div>
            @auth
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button class="btn btn-ghost w-full" type="submit">{{ __('app.nav.logout') }}</button>
                </form>
            @else
                <a class="btn btn-ghost w-full mb-2" href="{{ route('login') }}">{{ __('app.nav.login') }}</a>
                <a class="btn btn-primary w-full" href="{{ route('register') }}">{{ __('app.nav.register') }}</a>
            @endauth
        </div>
    </div>

</nav>

<style>
    .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); border: 0; white-space: nowrap; }
</style>

<script>
    (function () {
        var toggle = document.querySelector('.nav-toggle');
        var closeBtn = document.querySelector('.nav-close');
        var panel = document.getElementById('mobile-nav');
        if (!toggle || !panel) return;
        function open() { document.body.classList.add('nav-open'); panel.style.transform = 'translateX(0)'; toggle.setAttribute('aria-expanded', 'true'); }
        function close() { document.body.classList.remove('nav-open'); panel.style.transform = 'translateX(100%)'; toggle.setAttribute('aria-expanded', 'false'); }
        toggle.addEventListener('click', open);
        closeBtn.addEventListener('click', close);
        panel.addEventListener('click', function (e) { if (e.target === panel) close(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    })();
</script>
