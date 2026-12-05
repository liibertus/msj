@extends('layouts.app')
@section('content')
<section class="hero-section">
    <div class="hero-photo" style="background-image:url('{{ content_image(site_setting('hero_image_url')) }}')" role="img" aria-label="Tropical ocean wave and island coast"></div>
    <div class="container-shell hero-layout">
        <div class="hero-copy" data-aos="fade-up" data-aos-duration="850">
            <p class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span>{{ site_setting('hero_eyebrow', 'THE MENTAWAI ISLANDS · INDONESIA') }}</p>
            <h1 class="display-heading">{!! nl2br(e(site_lines('hero_title', 'Find your next great wave.'))) !!}</h1>
            <p class="hero-intro">{{ site_setting('hero_subtitle', 'Plan a surf escape to the Mentawai Islands with curated packages and local hosting arrangements.') }}</p>
            <div class="hero-actions"><a href="{{ route('packages.index') }}" class="button button-coconut" data-spa>{{ site_setting('hero_cta', 'Explore surf packages') }} <span>↗</span></a><a href="{{ route('destinations.index') }}" class="text-link text-link-light" data-spa>Explore the islands <span>↓</span></a></div>
        </div>
    </div>
</section>
<section class="intro-section intro-story-section section-pad">
    <div class="container-shell intro-story-shell">
        <div class="intro-story-topline">
            <p class="eyebrow"><span class="intro-story-eyebrow-mark" aria-hidden="true"></span>{{ site_setting('intro_eyebrow', 'THE ESCAPE BEGINS HERE') }}</p>
            <span class="intro-story-edition">MENTAWAI ISLANDS <i aria-hidden="true"></i> INDONESIA</span>
        </div>

        <div class="intro-story-layout">
            <div class="intro-story-title-block" data-aos="fade-up">
                <span class="intro-story-overline">A MORE PERSONAL WAY TO SURF</span>
                <h2 class="section-heading">{!! nl2br(e(site_lines('intro_title', 'Not just a trip.\nYour own surf story.'))) !!}</h2>
                <div class="intro-story-title-foot">
                    <span>YOUR JOURNEY, YOUR PACE</span>
                    <svg viewBox="0 0 100 32" role="img" aria-label="Stylised ocean waves"><path d="M1 9C15 1 23 17 37 9S59 1 73 9 87 17 99 9M1 20C15 12 23 28 37 20S59 12 73 20 87 28 99 20"/><path d="M1 29H47"/></svg>
                </div>
            </div>

            <div class="intro-story-copy-card" data-aos="fade-up" data-aos-delay="100">
                <div class="intro-story-copy-top"><span>01 / THE JOURNEY</span><span class="intro-story-copy-dot" aria-hidden="true"></span></div>
                <p>{{ site_setting('intro_body', 'From the first swell forecast to the details of your stay, we help make planning your Mentawai surf trip feel more personal and less complicated.') }}</p>
                <div class="intro-story-copy-foot">
                    <span class="intro-story-copy-monogram" aria-hidden="true">MSJ</span>
                    <span><strong>Mentawai Surf Journey</strong><small>TRIP PLANNING · LOCAL HOST COORDINATION</small></span>
                </div>
                <svg class="intro-story-copy-waves" viewBox="0 0 240 100" aria-hidden="true" focusable="false"><path d="M0 35C30 10 50 60 80 35S130 10 160 35 210 60 240 35M0 55C30 30 50 80 80 55S130 30 160 55 210 80 240 55M0 75C30 50 50 100 80 75S130 50 160 75 210 100 240 75"/></svg>
            </div>
        </div>

        <div class="intro-story-values" aria-label="How we support your surf trip">
            <article class="intro-story-value" data-aos="fade-up" data-aos-delay="0">
                <div class="intro-story-value-top"><span>01</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div>
                <h3>{{ site_setting('value_one', 'Curated surf stays') }}</h3>
                <p>Surf-stay options shaped around the kind of Mentawai trip you want.</p>
            </article>
            <article class="intro-story-value" data-aos="fade-up" data-aos-delay="70">
                <div class="intro-story-value-top"><span>02</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div>
                <h3>{{ site_setting('value_two', 'Local host coordination') }}</h3>
                <p>A clear connection with your local host for on-island arrangements.</p>
            </article>
            <article class="intro-story-value" data-aos="fade-up" data-aos-delay="140">
                <div class="intro-story-value-top"><span>03</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div>
                <h3>{{ site_setting('value_three', 'Clear trip enquiries') }}</h3>
                <p>Align dates, group details and expectations before you make plans.</p>
            </article>
        </div>
    </div>
</section>
@if($destinations->isNotEmpty())
<section class="destination-section section-pad section-dark">
    <div class="container-shell section-topline" data-aos="fade-up"><div><p class="eyebrow eyebrow-light">{{ site_setting('destinations_eyebrow', 'ISLANDS WORTH THE JOURNEY') }}</p><h2 class="section-heading section-heading-light">{!! nl2br(e(site_lines('destinations_title', 'Discover Mentawai.'))) !!}</h2></div><a href="{{ route('destinations.index') }}" class="text-link text-link-light" data-spa>All destinations <span>↗</span></a></div>
    <div class="container-shell destination-swiper swiper" data-swiper="destinations" data-swiper-mode="continuous" aria-label="Mentawai destination guides">
        <div class="swiper-wrapper">
            @foreach($destinations as $destination)
            <article class="swiper-slide destination-card destination-home-card">
                <a class="destination-image" href="{{ route('destinations.show', $destination->slug) }}" data-spa aria-label="Explore {{ $destination->title }}">
                    <img src="{{ content_image($destination->image_path) }}" alt="{{ $destination->title }} in the Mentawai Islands" loading="lazy">
                    <span class="image-arrow" aria-hidden="true">↗</span>
                </a>
                <div class="destination-card-copy">
                    <p class="card-location">{{ $destination->location ?: 'Mentawai Islands, Indonesia' }}</p>
                    <h3><a href="{{ route('destinations.show', $destination->slug) }}" data-spa>{{ $destination->title }}</a></h3>
                    <p>{{ $destination->excerpt }}</p>
                    <a href="{{ route('destinations.show', $destination->slug) }}" class="card-link" data-spa>Explore destination <span>↗</span></a>
                </div>
            </article>
            @endforeach
        </div>
        <div class="swiper-controls">
            <div class="swiper-arrows">
                <button type="button" class="swiper-prev" aria-label="Previous destination">←</button>
                <button type="button" class="swiper-next" aria-label="Next destination">→</button>
            </div>
        </div>
    </div>
</section>
@endif
@if($packages->isNotEmpty())
<section class="packages-section section-pad"><div class="container-shell section-topline" data-aos="fade-up"><div><p class="eyebrow">{{ site_setting('packages_eyebrow', 'FIND YOUR FIT') }}</p><h2 class="section-heading">{!! nl2br(e(site_lines('packages_title', 'Stay for the surf.\nChoose your escape.'))) !!}</h2></div><p class="section-side-copy">{{ site_setting('packages_intro', 'Choose a package to start your enquiry. Final inclusions, availability and arrangements are confirmed with the local host before payment.') }}</p></div>
    <div class="container-shell package-grid package-grid-count-{{ min($packages->count(), 3) }}">
        @foreach($packages as $package)
        <article class="package-card {{ $loop->last && $packages->count() > 1 ? 'package-card-featured' : '' }}" data-aos="fade-up" data-aos-delay="{{ $loop->index * 90 }}">
            @if($package->badge)<span class="package-badge">{{ $package->badge }}</span>@endif
            <div class="package-card-top"><span class="package-index">PACKAGE 0{{ $loop->iteration }}</span><span class="package-wave">〰</span></div>
            <h3>{{ $package->title }}</h3><p class="package-description">{{ $package->description }}</p>
            @include('partials.package-price', ['package' => $package])
            @if(is_array($package->features) && count($package->features))<ul class="feature-list">@foreach($package->features as $feature)<li><span>↗</span>{{ $feature }}</li>@endforeach</ul>@endif
            <a href="{{ route('contact', ['package' => $package->slug]) }}" class="button {{ $loop->last && $packages->count() > 1 ? 'button-coconut' : 'button-dark' }} button-full" data-spa>Ask about this package <span>↗</span></a>
        </article>
        @endforeach
    </div>
    <p class="container-shell pricing-note">Prices are shown per person per night. Package inclusions and availability are confirmed in writing before booking.</p>
</section>
@endif
@if($posts->isNotEmpty())
<section class="journal-section section-pad"><div class="container-shell section-topline" data-aos="fade-up"><div><p class="eyebrow">{{ site_setting('journal_eyebrow', 'FIELD NOTES & ISLAND STORIES') }}</p><h2 class="section-heading">{{ site_setting('journal_title', 'The surf journal.') }}</h2></div><a href="{{ route('journal.index') }}" class="text-link" data-spa>Read all stories <span>↗</span></a></div><div class="container-shell journal-grid">
@foreach($posts as $post)<article class="journal-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 70 }}"><a href="{{ route('journal.show', $post->slug) }}" class="journal-image" data-spa><img src="{{ content_image($post->image_path) }}" alt="{{ $post->title }}" loading="lazy"><span class="image-arrow">↗</span></a><div class="journal-meta"><span>MENTAWAI FIELD NOTES</span><span>{{ optional($post->published_at)->format('M d, Y') }}</span></div><div class="journal-card-author"><span class="author-avatar author-avatar-small">{{ mb_substr($post->author?->name ?: 'M', 0, 1) }}</span><span>By <strong>{{ $post->author?->name ?: 'Mentawai Surf Journey' }}</strong></span></div><h3><a href="{{ route('journal.show', $post->slug) }}" data-spa>{{ $post->title }}</a></h3><p>{{ $post->excerpt }}</p><a href="{{ route('journal.show', $post->slug) }}" class="card-link" data-spa>Read story <span>↗</span></a></article>@endforeach
</div></section>
@endif

@endsection
