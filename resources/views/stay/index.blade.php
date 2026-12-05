@extends('layouts.app')
@section('content')
<section class="page-hero stay-hero" style="--page-hero-image:url('{{ content_image(site_setting('stay_hero_image_url') ?: site_setting('hero_image_url')) }}')">
    <div class="container-shell page-hero-content" data-aos="fade-up">
        <p class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span>{{ site_setting('stay_hero_eyebrow', 'STAY, REST & RESET') }}</p>
        <h1 class="display-heading">{!! nl2br(e(site_lines('stay_hero_title', 'A place to recharge\nbetween waves.'))) !!}</h1>
        <p>{{ site_setting('stay_hero_body', 'Explore accommodation details and room arrangements at Bankvault Mentawai Surf Camp. Confirm the exact room setup and capacity for your dates before booking.') }}</p>
        
    </div>
</section>

<section class="section-pad stay-intro-section">
    <div class="container-shell stay-intro-grid" data-aos="fade-up">
        <div><p class="eyebrow"><span class="destination-eyebrow-mark" aria-hidden="true">✳</span> {{ site_setting('stay_intro_eyebrow', 'YOUR BASE BETWEEN SWELLS') }}</p><h2 class="section-heading">{!! nl2br(e(site_lines('stay_intro_title', 'A stay that lets you reset.'))) !!}</h2></div>
        <div class="stay-intro-copy"><p>{{ site_setting('stay_intro', 'A comfortable base makes a surf trip feel complete. Explore the room and shared-space information below, then ask us to confirm the exact setup for your travel dates.') }}</p><div class="stay-host-chip"><span class="stay-host-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M24 4C13 4 5 12 5 22c0 12 19 22 19 22s19-10 19-22C43 12 35 4 24 4Z"/><circle cx="24" cy="21" r="7"/></svg></span><span><small>{{ site_setting('stay_host_label', 'ACCOMMODATION HOST') }}</small><strong>{{ site_setting('partner_name', 'Bankvault Mentawai Surf Camp') }}</strong></span></div></div>
    </div>
    <div class="container-shell stay-capacity-band" data-aos="fade-up">
        <div class="stay-capacity-mark" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M6 22 24 7l18 15M11 20v21h26V20M19 41V27h10v14"/></svg></div>
        <div class="stay-capacity-copy"><p class="eyebrow eyebrow-light">{{ site_setting('stay_capacity_eyebrow', 'GROUP CAPACITY') }}</p><h2>{{ site_setting('stay_capacity_title', 'Space for your surf crew.') }}</h2><p>{{ site_setting('stay_capacity_body', 'Maximum group capacity depends on the rooms available for your dates. We confirm the room allocation with Bankvault Mentawai Surf Camp before your booking is finalised.') }}</p></div>
        <div class="stay-capacity-number"><strong>{{ $capacityLabel }}</strong><span>{{ site_setting('stay_capacity_metric_label', 'MAXIMUM GUESTS / STAY') }}</span></div>
    </div>
    <div class="container-shell stay-room-configuration" data-aos="fade-up">
        <article class="stay-room-config-item"><span class="stay-room-config-icon" aria-hidden="true">⌂</span><div><strong>{{ site_setting('stay_bedroom_count', '2') }} {{ site_setting('stay_bedroom_unit_label', 'bedrooms') }}</strong><p>{{ site_setting('stay_room_summary', 'Separate sleeping rooms for your surf crew.') }}</p></div></article>
        <article class="stay-room-config-item"><span class="stay-room-config-icon" aria-hidden="true">▤</span><div><strong>{{ site_setting('stay_beds_per_room', '4') }} {{ site_setting('stay_beds_per_room_label', 'beds per bedroom') }}</strong><p>{{ (int) site_setting('stay_bedroom_count', 2) * (int) site_setting('stay_beds_per_room', 4) }} {{ site_setting('stay_beds_summary', 'beds in total across the accommodation.') }}</p></div></article>
        <article class="stay-room-config-item"><span class="stay-room-config-icon" aria-hidden="true">✓</span><div><strong>{{ site_setting('stay_ensuite_title', 'Ensuite toilet') }}</strong><p>{{ site_setting('stay_ensuite_toilet', 'Yes — toilet inside each bedroom') }}</p></div></article>
    </div>
</section>

<section class="section-pad stay-detail-section">
    <div class="container-shell stay-detail-heading" data-aos="fade-up"><div><p class="eyebrow">{{ site_setting('stay_detail_eyebrow', 'ROOMS, SPACES & DETAILS') }}</p><h2 class="section-heading">{!! nl2br(e(site_lines('stay_detail_title', 'A closer look at your stay.'))) !!}</h2></div><p>{{ site_setting('stay_detail_body', 'Explore room and shared-space details managed through our CMS. Final arrangements are confirmed in your written trip plan.') }}</p></div>
    @if($stayItems->isNotEmpty())
        <div class="container-shell stay-stories">
            @foreach($stayItems as $item)
                @php
                    $highlights = collect(preg_split('/\r\n|\r|\n/', (string) $item->highlights))->map(fn ($line) => trim($line))->filter()->values();
                @endphp
                <article class="stay-story {{ $loop->odd ? 'stay-story-reverse' : '' }}" data-aos="fade-up">
                    <div class="stay-story-media">
                        <img src="{{ content_image($item->image_path) }}" alt="{{ $item->title }} at {{ site_setting('partner_name', 'Bankvault Mentawai Surf Camp') }}" loading="lazy">
                    </div>
                    <div class="stay-story-copy">
                        @if($item->category)<p class="stay-story-category">{{ $item->category }}</p>@endif
                        <h3>{{ $item->title }}</h3>
                        @if($item->room_size || $item->guest_capacity)
                            <div class="stay-room-stats">
                                @if($item->guest_capacity)<span><strong>{{ $item->guest_capacity }}</strong><small>{{ site_setting('stay_card_capacity_label', 'GUEST CAPACITY') }}</small></span>@endif
                                @if($item->room_size)<span><strong>{{ $item->room_size }}</strong><small>{{ site_setting('stay_card_room_label', 'ROOM / CONFIGURATION') }}</small></span>@endif
                            </div>
                        @endif
                        <p class="stay-story-description">{{ $item->description }}</p>
                        @if($highlights->isNotEmpty())
                            <ul class="stay-highlights">@foreach($highlights as $highlight)<li><span aria-hidden="true">✓</span><span>{{ $highlight }}</span></li>@endforeach</ul>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="container-shell stay-empty-state"><span class="stay-empty-icon" aria-hidden="true">⌂</span><h3>Stay details are being prepared.</h3><p>We are confirming room information and photos with Bankvault Mentawai Surf Camp. Use the trip-planning section below to check the available options for your dates.</p></div>
    @endif
</section>

<section class="stay-parallax" style="--stay-parallax-image:url('{{ content_image(site_setting('stay_parallax_image_url') ?: site_setting('hero_image_url')) }}')">
    <div class="stay-parallax-overlay"></div><div class="container-shell stay-parallax-content" data-aos="fade-up"><p class="eyebrow eyebrow-light">{{ site_setting('stay_parallax_eyebrow', 'THE ISLANDS SET THE PACE') }}</p><h2>{!! nl2br(e(site_lines('stay_parallax_title', 'Slow down. Settle in.\nChase the next swell.'))) !!}</h2><p>{{ site_setting('stay_parallax_body', 'Tell us your dates and group size so we can check the most suitable accommodation arrangement with the host.') }}</p><a href="{{ route('contact') }}" class="button button-coconut" data-spa>Plan your stay <span>↗</span></a></div>
</section>


@endsection
