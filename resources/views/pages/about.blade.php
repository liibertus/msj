@extends('layouts.app')
@section('content')
<section class="page-hero" style="--page-hero-image:url('{{ content_image(site_setting('about_hero_image_url') ?: site_setting('page_hero_image_url')) }}')"><div class="container-shell page-hero-content" data-aos="fade-up"><p class="eyebrow eyebrow-light">{{ site_setting('about_hero_eyebrow', 'THE SURFCAMP') }}</p><h1 class="display-heading">{!! nl2br(e(site_lines('about_hero_title', 'Good surf starts\nwith good planning.'))) !!}</h1><p>{{ site_setting('about_hero_body', 'We connect the dream of a Mentawai surf trip with the practical details that make it possible.') }}</p></div></section>
<section class="section-pad"><div class="container-shell about-grid"><div class="about-photo" data-aos="fade-up"><img src="{{ content_image(site_setting('about_image_url')) }}" alt="Surfer in tropical water" loading="lazy"><span class="photo-caption">THE MENTAWAI ISLANDS · INDONESIA</span></div><div class="about-copy" data-aos="fade-up" data-aos-delay="120"><p class="eyebrow">{{ site_setting('about_section_eyebrow', 'A SMALL TEAM, A BIG OCEAN') }}</p><h2 class="section-heading">{{ site_setting('about_title', 'A more thoughtful way to plan your Mentawai surf trip.') }}</h2><div class="prose-copy">{!! nl2br(e(site_lines('about_body', 'Mentawai Surf Journey helps surfers explore trip options, compare packages and start planning with local hosting partners.'))) !!}</div><a href="{{ route('contact') }}" class="button button-dark" data-spa>Start a conversation <span>↗</span></a></div></div></section>
<section class="how-we-work-section section-pad section-dark">
    <div class="container-shell how-we-work-heading" data-aos="fade-up">
        <div>
            <p class="eyebrow eyebrow-light">HOW WE WORK</p>
            <h2 class="section-heading section-heading-light">Clear details.<br><em>Local delivery.</em></h2>
        </div>
        <p class="how-we-work-intro">Mentawai Surf Journey helps you explore options and organise your trip enquiry. Bankvault Mentawai Surf Camp provides the local hosting and on-island services confirmed in your written booking offer.</p>
    </div>
    <div class="container-shell how-we-work-grid">
        <article class="how-work-card" data-aos="fade-up" data-aos-delay="0">
            <div class="how-work-card-top"><span class="how-work-number">01</span><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M8 10.5h32v22H22l-9 7v-7H8z"/><path d="M15 18h18M15 24h12"/></svg></div>
            <p class="how-work-kicker">FIRST · YOUR PLANS</p>
            <h3>Understand your trip</h3>
            <p>Tell us your preferred dates, group size, surf experience and what you need from your stay.</p>
        </article>
        <article class="how-work-card" data-aos="fade-up" data-aos-delay="90">
            <div class="how-work-card-top"><span class="how-work-number">02</span><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M8 13.5h32M8 24h32M8 34.5h20"/><circle cx="17" cy="13.5" r="3.5"/><circle cx="30" cy="24" r="3.5"/><circle cx="13" cy="34.5" r="3.5"/></svg></div>
            <p class="how-work-kicker">NEXT · THE DETAILS</p>
            <h3>Confirm scope and price</h3>
            <p>We check availability with the local host and provide a written quote outlining the price, inclusions and arrangements.</p>
        </article>
        <article class="how-work-card" data-aos="fade-up" data-aos-delay="180">
            <div class="how-work-card-top"><span class="how-work-number">03</span><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M24 5 39 11v11c0 10-6.5 16.5-15 21-8.5-4.5-15-11-15-21V11z"/><path d="m16 24 5 5 11-12"/></svg></div>
            <p class="how-work-kicker">THEN · YOUR JOURNEY</p>
            <h3>Travel with clear expectations</h3>
            <p>Before you commit, review the confirmed host, payment schedule, transfer plan and cancellation terms.</p>
        </article>
    </div>
    <div class="container-shell how-we-work-host-note" data-aos="fade-up"><span class="how-work-host-label">LOCAL HOST</span><strong>Bankvault Mentawai Surf Camp</strong><span>On-island services are delivered by the host as agreed in your booking offer.</span></div>
</section>
@endsection
