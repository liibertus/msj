<header class="site-header" id="top">
    <div class="container-shell nav-shell">
        <a href="{{ route('home') }}" class="brand-lockup" aria-label="Mentawai Surf Journey home" data-spa>
            <img src="{{ asset('images/mentawai-surf-journey-logo.webp') }}" alt="Mentawai Surf Journey logo" width="58" height="58" fetchpriority="high">
            <span class="brand-copy"><strong>MENTAWAI</strong><small>SURF JOURNEY</small></span>
        </a>
        <button class="mobile-menu-button" type="button" aria-expanded="false" aria-controls="primary-nav" data-menu-toggle><span></span><span></span><span></span><b class="sr-only">Toggle navigation</b></button>
        <nav class="primary-nav" id="primary-nav" aria-label="Primary navigation" data-menu-panel>
            <a href="{{ route('about') }}" data-spa>The Surfcamp</a>
            <a href="{{ route('packages.index') }}" data-spa>Surf Packages &amp; Rates</a>
            <a href="{{ route('stay.index') }}" data-spa>Stay &amp; Accommodation</a>
            <a href="{{ route('getting-here') }}" data-spa>Getting Here</a>
            <a href="{{ route('journal.index') }}" data-spa>Surf Journal</a>
            <div class="nav-dropdown" data-nav-dropdown>
                <button type="button" class="nav-dropdown-toggle" data-nav-dropdown-toggle aria-expanded="false" aria-controls="nav-explore-menu">
                    Explore <span class="nav-dropdown-caret" aria-hidden="true">⌄</span>
                </button>
                <div class="nav-dropdown-menu" id="nav-explore-menu" data-nav-dropdown-menu>
                    <a href="{{ route('destinations.index') }}" data-spa><span class="nav-dropdown-link-title">Destinations</span><small>Find your island</small></a>
                    <a href="{{ route('faq.index') }}" data-spa><span class="nav-dropdown-link-title">FAQ</span><small>Helpful answers</small></a>
                    <a href="{{ route('gallery.index') }}" data-spa><span class="nav-dropdown-link-title">Gallery</span><small>Photos and videos</small></a>
                </div>
            </div>
            @auth
                @role('super-admin')<a href="{{ route('admin.dashboard') }}" class="nav-admin" data-spa>CMS</a>@endrole
                <form action="{{ route('logout') }}" method="POST" data-spa class="nav-auth-form">@csrf<button type="submit" class="nav-login">Sign out</button></form>
            @else
                <a href="{{ route('login') }}" class="nav-login" data-spa>Sign In</a>
            @endauth
            <a href="{{ route('contact') }}" class="button button-small button-dark nav-cta" data-spa>Plan Your Trip <span>↗</span></a>
        </nav>
    </div>
</header>
