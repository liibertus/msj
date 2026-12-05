<footer class="site-footer">
    @unless(request()->routeIs('home', 'stay.index', 'getting-here', 'destinations.index', 'gallery.index') || request()->is('login') || request()->is('register'))
    <div class="container-shell footer-cta-band">
        <div class="footer-cta-copy"><p class="eyebrow eyebrow-light">YOUR NEXT CHAPTER IS OUT THERE</p><h2>Meet us where<br><em>the ocean opens.</em></h2><p>Tell us your dates and group size. We’ll help you start planning with our local hosting partner.</p></div>
        <a href="{{ route('contact') }}" class="button button-coconut footer-cta-button" data-spa>Plan your trip <span>↗</span></a>
    </div>
    @endunless
    <div class="container-shell footer-main">
        <div class="footer-brand" data-aos="fade-up">
            <a href="{{ route('home') }}" class="brand-lockup footer-lockup" data-spa>
                <img src="{{ asset('images/mentawai-surf-journey-logo.webp') }}" alt="Mentawai Surf Journey logo" width="58" height="58" loading="lazy">
                <span class="brand-copy"><strong>MENTAWAI</strong><small>SURF JOURNEY</small></span>
            </a>
            <p>{{ site_setting('footer_note', 'Local hosting and on-island services are provided by Bankvault Mentawai Surf Camp. Booking enquiries and trip planning are handled through Mentawai Surf Journey.') }}</p>
            <div class="footer-socials">
                @foreach(site_social_links() as $socialLink)
                    <a href="{{ $socialLink['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $socialLink['label'] }}">
                        @include('partials.social-icon', ['platform' => $socialLink['platform']])
                        <span>{{ $socialLink['label'] }}</span><span aria-hidden="true">↗</span>
                    </a>
                @endforeach
            </div>
        </div>
        <div class="footer-links"><h3>Explore</h3><a href="{{ route('destinations.index') }}" data-spa>Destinations</a><a href="{{ route('packages.index') }}" data-spa>Surf Packages &amp; Rates</a><a href="{{ route('getting-here') }}" data-spa>Getting Here</a><a href="{{ route('stay.index') }}" data-spa>Stay &amp; Accommodation</a><a href="{{ route('faq.index') }}" data-spa>FAQs</a><a href="{{ route('gallery.index') }}" data-spa>Photo & video gallery</a><a href="{{ route('journal.index') }}" data-spa>Surf Journal</a></div>
        <div class="footer-links"><h3>Discover Mentawai Surf Journey</h3><a href="{{ route('about') }}" data-spa>The Surfcamp</a><a href="{{ route('contact') }}" data-spa>Plan your trip</a><a href="{{ route('terms') }}" data-spa>Terms of use</a><a href="{{ route('privacy') }}" data-spa>Privacy policy</a></div>
        <div class="footer-contact"><h3>Find your escape</h3><p>{{ site_setting('contact_location', 'Mentawai Islands, West Sumatra, Indonesia') }}</p>@if(site_setting('contact_email'))<a href="mailto:{{ site_setting('contact_email') }}">{{ site_setting('contact_email') }}</a>@endif @if(site_setting('contact_phone_display'))<a href="tel:{{ public_phone_e164(site_setting('contact_phone_display', '+62 823-1550-9025')) }}">{{ public_phone_display(site_setting('contact_phone_display', '+62 823-1550-9025')) }}</a>@endif</div>
    </div>
    <div class="container-shell footer-bottom"><span>© {{ date('Y') }} Mentawai Surf Journey</span><span class="footer-legal-links"><a href="{{ route('terms') }}" data-spa>Terms of Use</a><a href="{{ route('privacy') }}" data-spa>Privacy Policy</a><span>Built for the love of the ocean.</span></span></div>
</footer>
