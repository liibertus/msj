@extends('layouts.app')
@section('content')
<article class="journal-article">
    <header class="article-hero journal-article-hero">
        <div class="article-hero-image"><img src="{{ content_image($post->image_path) }}" alt="{{ $post->title }}" fetchpriority="high"></div>
        <div class="container-shell article-hero-content" data-aos="fade-up">
            <p class="eyebrow eyebrow-light">MENTAWAI FIELD NOTES <span class="hero-separator">/</span> {{ optional($post->published_at)->format('M d, Y') }}</p>
            <h1 class="display-heading">{{ $post->title }}</h1>
            <p>{{ $post->excerpt }}</p>
            <div class="article-author-line"><span class="author-avatar">{{ mb_substr($post->author?->name ?: 'M', 0, 1) }}</span><span>Written by <strong>{{ $post->author?->name ?: 'Mentawai Surf Journey' }}</strong></span></div>
            <div class="article-stats"><span>◷ {{ max(1, (int) ceil(str_word_count(strip_tags($post->body))/220)) }} min read</span><span>♡ {{ $post->likes_count ?? 0 }} likes</span><span>▤ {{ $post->approved_comments_count ?? 0 }} comments</span></div>
        </div>
    </header>
    <section class="section-pad"><div class="container-shell article-layout"><div class="article-body">
        <div class="prose-copy prose-article">{!! nl2br(e($post->body)) !!}</div>
        @if($post->youtubeEmbedUrl())<section class="journal-video-section" aria-label="Related YouTube video"><p class="eyebrow">WATCH THE STORY</p><div class="journal-video-frame"><iframe src="{{ $post->youtubeEmbedUrl() }}" title="YouTube video for {{ $post->title }}" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div></section>@endif
        <div class="article-engagement" id="engagement"><div><p class="eyebrow">WAS THIS HELPFUL?</p><h3>Share a little love.</h3></div>
            @auth
                @role('guest')<form action="{{ route('journal.like', $post) }}" method="POST" data-spa>@csrf<button type="submit" class="button button-outline">♡ Like this article <span>({{ $post->likes_count ?? 0 }})</span></button></form>@endrole
                @role('super-admin')<span class="admin-engagement-note">You’re browsing as the Mentawai Surf Journey team.</span>@endrole
            @else<a href="{{ route('login') }}" class="button button-outline" data-spa>Sign in to like <span>↗</span></a>@endauth
        </div>
        <section class="comments-section" id="comments">
            <div class="comments-heading"><div><p class="eyebrow">COMMUNITY NOTES</p><h2 class="section-heading">Conversation <em>corner.</em></h2></div><span>{{ $post->approved_comments_count ?? $comments->count() }} comments & replies</span></div>
            <div class="comment-thread-list">
                @forelse($comments as $comment)
                    @include('journal.partials.comment', ['comment' => $comment, 'post' => $post, 'depth' => 0])
                @empty
                    <div class="comments-empty"><span class="comments-empty-icon">↳</span><p>No conversation yet.</p><span>Be the first to share a helpful thought or question.</span></div>
                @endforelse
            </div>
            @auth
                @if(auth()->user()->hasAnyRole(['guest', 'super-admin']))
                    <form action="{{ route('journal.comment', $post) }}" method="POST" class="comment-form comment-main-form" data-spa>
                        @csrf
                        <div class="comment-form-heading"><span class="comment-form-icon">✎</span><div><label for="comment-body">Join the conversation</label><p>Posting as <strong>{{ auth()->user()->name }}</strong></p></div></div>
                        <textarea name="body" id="comment-body" rows="4" maxlength="2000" required placeholder="Share a question, useful tip or thoughtful comment…">{{ old('body') }}</textarea>
                        @error('body')<p class="field-error">{{ $message }}</p>@enderror
                        <div class="comment-form-footer"><span>Your comment appears immediately after submission.</span><button class="button button-dark" type="submit">Post comment <span>↗</span></button></div>
                    </form>
                @endif
            @else
                <div class="comment-signin"><p>Want to join the conversation?</p><a href="{{ route('login') }}" class="text-link" data-spa>Sign in <span>↗</span></a><span>or</span><a href="{{ route('register') }}" class="text-link" data-spa>create a guest account <span>↗</span></a></div>
            @endauth
        </section>
    </div><aside class="article-sidebar"><p class="eyebrow">READY TO GO?</p><h3>Make the next wave your own.</h3><p>Explore the package options or send us your preferred dates to begin planning.</p><a href="{{ route('packages.index') }}" class="button button-dark button-full" data-spa>Explore packages ↗</a><hr><a href="{{ route('journal.index') }}" class="sidebar-link" data-spa>← Back to the journal</a></aside></div></section>
</article>
@endsection
