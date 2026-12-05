@extends('layouts.app')
@section('content')
<section class="page-hero page-hero-short getting-here-hero" style="--page-hero-image:url('{{ content_image(site_setting('getting_here_hero_image_url') ?: site_setting('page_hero_image_url')) }}')">
    <div class="container-shell page-hero-content" data-aos="fade-up">
        <p class="eyebrow eyebrow-light">{{ site_setting('getting_here_hero_eyebrow', 'THE ROUTE TO THE ISLANDS') }}</p>
        <h1 class="display-heading">{!! nl2br(e(site_lines('getting_here_hero_title', 'Getting here,\nstep by step.'))) !!}</h1>
        <p>{{ site_setting('getting_here_hero_body', 'From your arrival in Padang to Bankvault Mentawai Surf Camp, use this guide as a starting point and confirm each travel detail for your dates.') }}</p>
    </div>
</section>

<section class="section-pad getting-here-section">
    <div class="container-shell getting-here-intro" data-aos="fade-up">
        <div><p class="eyebrow"><span class="destination-eyebrow-mark" aria-hidden="true">↘</span> YOUR JOURNEY, MAPPED OUT</p><h2 class="section-heading">One leg at a time.</h2></div>
        <div class="getting-here-intro-copy"><p>{{ site_setting('getting_here_intro', 'The journey to the Mentawai Islands usually involves more than one leg. Follow these steps as a planning guide, then confirm current schedules, transfer points, tickets and pick-up arrangements with your booking contact before departure.') }}</p><div class="getting-here-route-pill"><span class="route-pill-dot"></span> PADANG <span aria-hidden="true">→</span> MENTAWAI <span aria-hidden="true">→</span> BANKVAULT SURFCAMP</div></div>
    </div>

    @if($steps->isNotEmpty())
        <div class="container-shell getting-here-timeline">
            @foreach($steps as $step)
                <article class="getting-step {{ $loop->even ? 'getting-step-reverse' : '' }}" data-aos="fade-up">
                    <div class="getting-step-media">
                        <img src="{{ content_image($step->image_path) }}" alt="{{ $step->title }} — travel step {{ $step->step_number }}" loading="lazy">
                        <span class="getting-step-image-number">{{ str_pad((string) $step->step_number, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="getting-step-image-label">{{ $step->stage_label ?: 'JOURNEY STEP' }}</span>
                    </div>
                    <div class="getting-step-copy">
                        <div class="getting-step-topline"><span class="getting-step-badge">STEP {{ str_pad((string) $step->step_number, 2, '0', STR_PAD_LEFT) }}</span><span class="getting-step-line" aria-hidden="true"></span></div>
                        <p class="eyebrow">{{ $step->stage_label ?: 'TRAVEL GUIDE' }}</p>
                        <h2>{{ $step->title }}</h2>
                        @if($step->location)<p class="getting-step-location"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12Z"/><circle cx="12" cy="9" r="2.5"/></svg>{{ $step->location }}</p>@endif
                        <p class="getting-step-description">{{ $step->description }}</p>
                        @if($step->travel_tip)<div class="getting-step-tip"><span class="getting-step-tip-icon" aria-hidden="true">↗</span><div><strong>Good to know</strong><p>{{ $step->travel_tip }}</p></div></div>@endif
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="container-shell"><div class="empty-state getting-empty-state"><h3>Your route guide is being prepared.</h3><p>Our team is preparing the latest travel steps. Use the route-confirmation panel below to get guidance for your selected dates.</p></div></div>
    @endif

    <div class="container-shell getting-here-note" data-aos="fade-up">
        <div class="getting-note-symbol" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M24 4 44 40H4Z"/><path d="M24 17v10M24 33v1"/></svg></div>
        <div><p class="eyebrow eyebrow-light">BEFORE YOU DEPART</p><h2>{{ site_setting('getting_here_planning_note_title', 'Confirm before you travel') }}</h2><p>{{ site_setting('getting_here_planning_note_body', 'Departure schedules, ports, transfer methods and travel times can change. Confirm the full itinerary with your booking contact before travelling.') }}</p></div>
        <a href="{{ route('contact') }}" class="button button-coconut" data-spa>Confirm my route <span>↗</span></a>
    </div>
</section>
@endsection
