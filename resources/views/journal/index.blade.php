@extends('layouts.app')
@section('content')
<section class="page-hero page-hero-short" style="--page-hero-image:url('{{ content_image(site_setting('journal_hero_image_url') ?: site_setting('hero_image_url')) }}')">
    <div class="container-shell page-hero-content" data-aos="fade-up">
        <p class="eyebrow eyebrow-light">FIELD NOTES &amp; ISLAND STORIES</p>
        <h1 class="display-heading">Surf Journal &amp; Mentawai Guides</h1>
        <p>Practical surf-trip advice, destination notes and stories to help you plan your time in the Mentawai Islands.</p>
    </div>
</section>
<section class="section-pad">
    @if($posts->count())
        <div class="container-shell journal-grid journal-grid-page">
            @foreach($posts as $post)
                @php($shareCount = (int) ($post->shares_count ?? 0))
                <article class="journal-card" data-aos="fade-up">
                    <a href="{{ route('journal.show', $post->slug) }}" class="journal-image" data-spa>
                        <img src="{{ content_image($post->image_path) }}" alt="{{ $post->title }}" loading="lazy">
                        <span class="image-arrow" aria-hidden="true">↗</span>
                    </a>
                    <div class="journal-card-content">
                        <div class="journal-meta">
                            <span class="journal-meta-author">By {{ $post->author?->name ?: 'Mentawai Surf Journey' }}</span>
                            <time datetime="{{ optional($post->published_at)->toAtomString() }}">{{ optional($post->published_at)->format('M d, Y') }}</time>
                        </div>
                        <h3><a href="{{ route('journal.show', $post->slug) }}" data-spa>{{ \Illuminate\Support\Str::title(mb_strtolower($post->title)) }}</a></h3>
                        <p>{{ $post->excerpt }}</p>
                        <div class="journal-card-bottom">
                        <div class="journal-card-stats" aria-label="Article engagement">
                            <span class="journal-stat" title="{{ (int) ($post->likes_count ?? 0) }} likes" aria-label="{{ (int) ($post->likes_count ?? 0) }} likes">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20.8 4.9a5.4 5.4 0 0 0-7.6 0L12 6.1l-1.2-1.2a5.4 5.4 0 0 0-7.6 7.6l1.2 1.2L12 21l7.6-7.3 1.2-1.2a5.4 5.4 0 0 0 0-7.6Z"/></svg>
                                <span>{{ (int) ($post->likes_count ?? 0) }}</span>
                            </span>
                            <span class="journal-stat" title="{{ (int) ($post->approved_comments_count ?? 0) }} comments" aria-label="{{ (int) ($post->approved_comments_count ?? 0) }} comments">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20.5 11.5a8.3 8.3 0 0 1-8.5 8.3 9 9 0 0 1-3.7-.8L3 20l1.1-4.5a8.1 8.1 0 0 1-1.4-4.5A8.4 8.4 0 0 1 11.5 3h.5a8.3 8.3 0 0 1 8.5 8.1Z"/></svg>
                                <span>{{ (int) ($post->approved_comments_count ?? 0) }}</span>
                            </span>
                            <button type="button" class="journal-stat journal-stat-share" data-journal-share
                                data-share-url="{{ route('journal.show', $post->slug) }}"
                                data-share-title="{{ $post->title }}"
                                data-share-text="{{ $post->excerpt }}"
                                data-share-endpoint="{{ route('journal.share', $post) }}"
                                aria-label="Share {{ $post->title }}; {{ $shareCount }} shares"
                                title="Share this story">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.7 10.6 6.6-4.2M8.7 13.4l6.6 4.2"/></svg>
                                <span data-share-count-label>{{ $shareCount }}</span>
                                <span class="sr-only" data-share-feedback aria-live="polite"></span>
                            </button>
                        </div>
                            <a href="{{ route('journal.show', $post->slug) }}" class="card-link" data-spa>Read story <span>↗</span></a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="container-shell pagination-wrap">{{ $posts->links() }}</div>
    @else
        <div class="container-shell empty-state"><p>New journal stories are on the way.</p></div>
    @endif
</section>
@endsection
