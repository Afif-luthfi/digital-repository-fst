<nav class="navbar glass">
    <a href="{{ route('home') }}" class="brand">FST <span>Digital Repository</span></a>
    <div class="nav-links">
        <a href="{{ route('home') }}">{{ __('app.nav.home') }}</a>
        @auth
            <a href="{{ route('my-documents.index') }}">{{ __('app.nav.my_documents') }}</a>
            <a href="{{ route('bookmarks.index') }}">{{ __('app.nav.bookmarks') }}</a>
            <a href="{{ route('history.index') }}">{{ __('app.nav.history') }}</a>
            <a href="{{ route('dashboard') }}">{{ __('app.nav.dashboard') }}</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}">{{ __('app.nav.admin') }}</a>
            @endif
        @endauth
    </div>
    <div class="nav-actions">
        <div class="lang-switch" aria-label="{{ __('app.language') }}">
            <a href="{{ route('locale.set', 'id') }}" class="{{ app()->getLocale() === 'id' ? 'active' : '' }}">ID</a>
            <a href="{{ route('locale.set', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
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
</nav>
