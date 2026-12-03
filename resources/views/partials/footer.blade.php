<footer class="footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg class="brand-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </span>
                <span class="brand-text">FST <span class="brand-sub">Digital Repository</span></span>
            </a>
            <p>{{ __('app.catalog.subtitle') }}</p>
        </div>

        <div>
            <p class="footer-title">{{ __('app.nav.menu') }}</p>
            <div class="footer-links">
                <a href="{{ route('home') }}">{{ __('app.nav.home') }}</a>
                <a href="{{ auth()->check() ? route('my-documents.create') : route('register') }}">{{ __('app.document.add') }}</a>
                @auth
                    <a href="{{ route('my-documents.index') }}">{{ __('app.nav.my_documents') }}</a>
                @else
                    <a href="{{ route('login') }}">{{ __('app.nav.login') }}</a>
                @endauth
            </div>
        </div>

        <div class="footer-meta">
            <p class="footer-title">{{ __('app.language') }}</p>
            <div class="lang-switch" role="group" aria-label="{{ __('app.language') }}">
                @foreach (['id', 'en'] as $locale)
                    <a href="{{ route('locale.set', $locale) }}" class="lang-btn{{ app()->getLocale() === $locale ? ' lang-active' : '' }}" hreflang="{{ $locale }}">{{ strtoupper($locale) }}</a>
                @endforeach
            </div>
            <p class="meta">© {{ date('Y') }} {{ config('app.name') }}</p>
        </div>
    </div>
</footer>
