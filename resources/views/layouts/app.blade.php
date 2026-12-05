<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $seo['title'] ?? site_setting('seo_default_title', 'Mentawai Surf Journey | Surf Trips in the Mentawai Islands') }}</title>
    <meta name="description" content="{{ $seo['description'] ?? site_setting('seo_default_description', 'Plan your surf trip to the Mentawai Islands with curated packages and local hosting arrangements.') }}">
    <meta name="robots" content="{{ $seo['robots'] ?? (request()->is('admin') || request()->is('admin/*') || request()->is('login') || request()->is('register') ? 'noindex,nofollow' : 'index,follow,max-image-preview:large') }}">
    <link rel="canonical" id="canonical-link" href="{{ $seo['canonical'] ?? url()->current() }}">
    <meta property="og:type" content="{{ $seo['type'] ?? 'website' }}" id="og-type">
    <meta property="og:site_name" content="Mentawai Surf Journey">
    <meta property="og:title" content="{{ $seo['title'] ?? site_setting('seo_default_title', 'Mentawai Surf Journey') }}" id="og-title">
    <meta property="og:description" content="{{ $seo['description'] ?? site_setting('seo_default_description', 'Plan a Mentawai surf trip.') }}" id="og-description">
    <meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}" id="og-url">
    <meta property="og:image" content="{{ $seo['image'] ?? content_image(site_setting('seo_default_image_url'), asset('images/mentawai-surf-journey-logo.png')) }}" id="og-image">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] ?? site_setting('seo_default_title', 'Mentawai Surf Journey | Surf Trips in the Mentawai Islands') }}" id="twitter-title">
    <meta name="twitter:description" content="{{ $seo['description'] ?? site_setting('seo_default_description', 'Plan your surf trip to the Mentawai Islands with curated packages and local hosting arrangements.') }}" id="twitter-description">
    <meta name="twitter:image" content="{{ $seo['image'] ?? content_image(site_setting('seo_default_image_url'), asset('images/mentawai-surf-journey-logo.png')) }}" id="twitter-image">
    <meta name="theme-color" content="#073B43">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon-64.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json" id="site-schema">{!! json_encode($seo['schema'] ?? ['@context' => 'https://schema.org', '@type' => 'TravelAgency', 'name' => 'Mentawai Surf Journey', 'url' => config('app.url'), 'logo' => asset('images/mentawai-surf-journey-logo.png'), 'description' => site_setting('seo_default_description', 'Surf trips and package planning for the Mentawai Islands, Indonesia.'), 'areaServed' => ['@type' => 'Place', 'name' => 'Mentawai Islands, Indonesia'], 'sameAs' => array_values(array_column(site_social_links(), 'url'))], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
</head>
<body class="min-h-screen bg-coconut text-ocean antialiased">
    @include('partials.header')
    @include('partials.flash')
    <main id="app-content" data-page-outlet>
        @yield('content')
        @include('partials.promotion-popup')
    </main>
    @include('partials.footer')
    <a href="#top" class="back-to-top" aria-label="Back to top">↑</a>
</body>
</html>
