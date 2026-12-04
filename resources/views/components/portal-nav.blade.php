<header class="portal-header">
    <div class="portal-nav-wrap">
        <a class="portal-brand" href="{{ route('portal.home') }}" aria-label="ACCIMT Space Events home">
            <img src="{{ asset('uploads/Logo.png') }}" alt="ACCIMT — Arthur C. Clarke Institute for Modern Technologies">
        </a>
        <button class="portal-menu-toggle" type="button" aria-expanded="false" aria-controls="portal-menu" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>
        <nav class="portal-menu" id="portal-menu" aria-label="Main navigation">
            <div class="portal-menu-links">
                <a class="{{ request()->routeIs('portal.home') ? 'is-active' : '' }}" href="{{ route('portal.home') }}">Home</a>
                <a class="{{ request()->routeIs('portal.events', 'portal.event', 'portal.participants') ? 'is-active' : '' }}" href="{{ route('portal.events') }}">Events</a>
                <a class="{{ request()->routeIs('portal.results') ? 'is-active' : '' }}" href="{{ route('portal.results') }}">Winners</a>
                <a class="{{ request()->routeIs('portal.gallery') ? 'is-active' : '' }}" href="{{ route('portal.gallery') }}">Gallery</a>
                <a class="{{ request()->routeIs('portal.about') ? 'is-active' : '' }}" href="{{ route('portal.about') }}">About</a>
                <a class="{{ request()->routeIs('portal.contact') ? 'is-active' : '' }}" href="{{ route('portal.contact') }}">Contact</a>
            </div>
            <div class="portal-menu-actions">
                @auth
                    <a class="portal-button portal-button-light" href="{{ route('portal.account.show') }}">My account</a>
                    @if(auth()->user()->isAdmin())
                        <a class="portal-button portal-button-dark" href="{{ route('space_event.dashboard') }}">Admin portal</a>
                    @endif
                    <form method="POST" action="{{ route('portal.logout') }}">@csrf<button class="portal-text-button" type="submit">Sign out</button></form>
                @else
                    <a class="portal-button portal-button-light" href="{{ route('portal.login') }}">Sign in</a>
                    <a class="portal-button portal-button-dark" href="{{ route('portal.register') }}">Register</a>
                    <a class="portal-admin-link" href="{{ route('admin.login') }}">Admin portal <span aria-hidden="true">→</span></a>
                @endauth
            </div>
        </nav>
    </div>
</header>
<script>
    (() => {
        const toggle = document.querySelector('.portal-menu-toggle');
        const menu = document.querySelector('#portal-menu');
        if (!toggle || !menu) return;
        toggle.addEventListener('click', () => {
            const open = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!open));
            menu.classList.toggle('is-open', !open);
        });
    })();
</script>
