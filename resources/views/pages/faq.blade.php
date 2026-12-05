@extends('layouts.app')
@section('content')
<section class="page-hero faq-hero" style="--page-hero-image:url('{{ content_image(site_setting('faq_hero_image_url') ?: site_setting('page_hero_image_url')) }}')"><div class="container-shell page-hero-content" data-aos="fade-up"><p class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span>{{ site_setting('faq_hero_eyebrow', 'GOOD QUESTIONS, CLEAR ANSWERS') }}</p><h1 class="display-heading">{!! nl2br(e(site_lines('faq_hero_title', 'Before you\nmake the trip.'))) !!}</h1><p>{{ site_setting('faq_hero_body', 'Find practical answers about packages, travel arrangements, accommodation and booking with Mentawai Surf Journey and our local host.') }}</p></div></section>
<section class="section-pad faq-main-section"><div class="container-shell faq-intro-row" data-aos="fade-up"><div><p class="eyebrow">TRIP PLANNING NOTES</p><h2 class="section-heading">Good to know before you go.</h2></div><p>{{ site_setting('faq_intro', 'Every trip depends on dates, conditions and confirmed arrangements. If a detail is important to you, ask us before making non-refundable travel plans.') }}</p></div>
@if($faqs->isNotEmpty())
    <div class="container-shell faq-layout faq-layout-single">
        <aside class="faq-side-note"><span class="faq-side-mark" aria-hidden="true"><svg class="faq-phone-icon" viewBox="0 0 24 24" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.69 2.8a2 2 0 0 1-.45 2.11L8.08 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.84.57 2.8.69A2 2 0 0 1 22 16.92z"/></svg></span><p class="eyebrow">NEED A HAND?</p><h3>We are happy to help.</h3><p>Some details depend on your dates and group. Send us your questions and we will confirm them with the local host.</p><a href="{{ route('contact') }}" class="text-link" data-spa>Ask about your trip <span>↗</span></a></aside>
        <div class="faq-groups"><div class="faq-accordion">
            @foreach($faqs as $faq)
                <details class="faq-item"><summary><span class="faq-question-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="faq-question">{{ \Illuminate\Support\Str::title(mb_strtolower($faq->title)) }}</span><span class="faq-toggle" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span></summary><div class="faq-answer"><div class="faq-answer-inner">{!! nl2br(e($faq->body)) !!}</div></div></details>
            @endforeach
        </div></div>
    </div>
@else
    <div class="container-shell faq-empty-state"><span class="faq-side-mark" aria-hidden="true"><svg class="faq-phone-icon" viewBox="0 0 24 24" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.69 2.8a2 2 0 0 1-.45 2.11L8.08 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.84.57 2.8.69A2 2 0 0 1 22 16.92z"/></svg></span><h3>We are collecting the most useful answers.</h3><p>For now, send your dates and questions directly. We will confirm accommodation and trip arrangements with Bankvault Mentawai Surf Camp.</p><a href="{{ route('contact') }}" class="button button-dark" data-spa>Ask your question <span>↗</span></a></div>
@endif
</section>
@endsection
