@extends('layouts.app')
@section('content')
<section class="page-hero page-hero-short" style="--page-hero-image:url('{{ content_image(site_setting('destinations_hero_image_url') ?: site_setting('page_hero_image_url')) }}')">
    <div class="container-shell page-hero-content" data-aos="fade-up">
        <p class="eyebrow eyebrow-light">{{ site_setting('destinations_hero_eyebrow', 'EXPLORE THE ARCHIPELAGO') }}</p>
        <h1 class="display-heading">{!! nl2br(e(site_lines('destinations_hero_title', 'Many islands.\nOne wild horizon.'))) !!}</h1>
        <p>{{ site_setting('destinations_hero_body', 'Browse our destination notes and use them as a starting point for a conversation about your surf trip.') }}</p>
    </div>
</section>

<section class="section-pad destination-index-section">
    <div class="container-shell">
        <div class="destination-index-intro" data-aos="fade-up">
            <div class="destination-index-heading">
                <p class="eyebrow"><span class="destination-eyebrow-mark" aria-hidden="true">✳</span> DESTINATION FIELD GUIDE</p>
                <h2 class="section-heading">{{ site_setting('destinations_title', 'Get to know Mentawai.') }}</h2>
            </div>
            <div class="destination-index-intro-copy">
                <p>Each island has its own character. Explore these guides for a first look, then check travel times, conditions and arrangements with the local host for your exact dates.</p>
                <div class="destination-index-facts">
                    <div><strong>{{ $totalDestinations }}</strong><span>published guides</span></div>
                    <div><strong>MENTAWAI</strong><span>West Sumatra, Indonesia</span></div>
                </div>
            </div>
        </div>

        @if($destinations->count())
            <div class="destination-grid destination-index-grid" id="destination-card-grid">
                @include('destinations.partials.cards', ['destinations' => $destinations, 'startIndex' => 0])
            </div>
            <div class="destination-load-more-wrap" data-aos="fade-up">
                <p id="destination-load-more-status" class="destination-load-more-status" aria-live="polite">Showing {{ $destinations->count() }} of {{ $totalDestinations }} destination guides.</p>
                @if($hasMoreDestinations)
                    <button
                        type="button"
                        class="button button-dark destination-load-more-button"
                        data-destination-load-more
                        data-load-url="{{ route('destinations.load-more') }}"
                        data-grid-target="#destination-card-grid"
                        data-status-target="#destination-load-more-status"
                        data-next-offset="{{ $destinations->count() }}"
                        data-label="Load more destinations"
                    >Load more destinations <span aria-hidden="true">↓</span></button>
                @endif
            </div>
        @else
            <div class="empty-state"><p>Destination guides will appear here as they are published.</p></div>
        @endif

        <div class="destination-plan-cta" data-aos="fade-up">
            <div><p class="eyebrow eyebrow-light">NEED HELP PLANNING?</p><h2>Let’s find the right island escape.</h2><p>Share your dates, group size and surf experience. We’ll help you request the relevant details from Bankvault Mentawai Surf Camp.</p></div>
            <a href="{{ route('contact') }}" class="button button-coconut" data-spa>Plan your trip <span>↗</span></a>
        </div>
    </div>
</section>
@endsection
