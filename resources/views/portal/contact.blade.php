@extends('layouts.portal')
@section('title', 'Contact us')
@section('content')
<section class="portal-contact-page">
    <div class="portal-container">
        <div class="portal-contact-content">
            <span class="portal-kicker">How can we help?</span>
            <h1>Contact us</h1>
            <p class="portal-contact-intro">Questions about an event or this portal? We’re here to help and look forward to hearing from you.</p>

            <div class="portal-contact-details">
                <div class="portal-contact-item">
                    <span class="portal-contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"></path>
                            <circle cx="12" cy="10" r="2.5"></circle>
                        </svg>
                    </span>
                    <span class="portal-contact-copy">
                        <strong>Visit the institute</strong>
                        <span>Arthur C. Clarke Institute for Modern Technologies</span>
                        <span>Space Applications Division · Sri Lanka</span>
                    </span>
                </div>

                <a class="portal-contact-item portal-contact-link" href="https://www.accimt.ac.lk/" target="_blank" rel="noopener noreferrer">
                    <span class="portal-contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"></path>
                        </svg>
                    </span>
                    <span class="portal-contact-copy">
                        <strong>Official institute website</strong>
                        <span>www.accimt.ac.lk</span>
                    </span>
                    <span class="portal-contact-arrow" aria-hidden="true">↗</span>
                </a>
            </div>

            <p class="portal-contact-note">For the latest phone and email details, please visit the institute’s official website.</p>
        </div>
    </div>
</section>
@endsection
