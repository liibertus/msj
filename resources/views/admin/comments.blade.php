@extends('layouts.app')
@section('content')
<section class="container-shell admin-shell">
    <div class="admin-heading-row"><div><p class="eyebrow">JOURNAL COMMUNITY</p><h1>Conversation inbox.</h1><p>Guest comments appear immediately. Reply as the Mentawai Surf Journey team to keep the conversation helpful and personal.</p></div></div>
    @include('admin.partials-nav')
    <div class="admin-panel">
        <div class="admin-panel-header"><h2>Recent comments & replies</h2><span class="status-pill">{{ $comments->total() }} messages</span></div>
        @forelse($comments as $comment)
            <article class="admin-comment admin-comment-thread-item">
                <div>
                    <div class="admin-comment-meta"><strong>{{ $comment->user?->name ?: 'Guest' }}</strong> · {{ $comment->user?->email ?: 'Account unavailable' }} · {{ $comment->created_at->format('M d, Y H:i') }}</div>
                    @if($comment->parent)<p class="admin-reply-context">Replying to {{ $comment->parent->user?->name ?: 'a guest' }}</p>@endif
                    <p class="admin-comment-body">{{ $comment->body }}</p>
                    <div class="admin-comment-meta">Article: <a class="text-link admin-inline-link" href="{{ route('journal.show', $comment->post->slug) }}" target="_blank" rel="noopener">{{ $comment->post->title }} ↗</a></div>
                </div>
                <div class="admin-comment-actions">
                    <details class="admin-inline-reply">
                        <summary class="small-action">Reply ↗</summary>
                        <form action="{{ route('journal.comment', $comment->post) }}" method="POST" class="comment-form admin-reply-form" data-spa>
                            @csrf
                            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                            <label for="admin-reply-{{ $comment->id }}">Reply as {{ auth()->user()->name }}</label>
                            <textarea id="admin-reply-{{ $comment->id }}" name="body" rows="3" maxlength="2000" required placeholder="Write a reply…"></textarea>
                            <button type="submit" class="button button-dark button-small">Post reply <span>↗</span></button>
                        </form>
                    </details>
                </div>
            </article>
        @empty
            <div class="empty-admin">No comments yet. New guest conversations will appear here.</div>
        @endforelse
        <div class="admin-panel-body pagination-links">{{ $comments->links() }}</div>
    </div>
</section>
@endsection
