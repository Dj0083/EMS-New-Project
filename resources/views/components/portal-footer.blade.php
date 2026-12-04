<footer class="portal-footer">
    <div class="portal-footer-inner">
        <a class="portal-brand portal-brand-footer" href="{{ route('portal.home') }}">
            <img src="{{ asset('uploads/Logo_white_words.png') }}" alt="ACCIMT — Arthur C. Clarke Institute for Modern Technologies">
        </a>
        <p>Events, achievements, and memories from the Space Applications Division.</p>
        <div class="portal-footer-links"><a href="{{ route('portal.about') }}">About</a><a href="{{ route('portal.contact') }}">Contact</a><a href="https://www.accimt.ac.lk/" target="_blank" rel="noopener">ACCIMT website ↗</a></div>
        <small class="portal-copyright">© {{ now()->year }} Arthur C. Clarke Institute for Modern Technologies</small>
    </div>
</footer>
