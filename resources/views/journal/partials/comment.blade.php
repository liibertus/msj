@php
    $depth = $depth ?? 0;
    $commentUser = $comment->user;
    $isAuthorSuperAdmin = $commentUser?->hasRole('super-admin') ?? false;
@endphp
<article class="comment-thread {{ $depth > 0 ? 'comment-thread-nested' : '' }}" id="comment-{{ $comment->id }}" style="--comment-depth: {{ min($depth, 4) }}">
    <div class="comment-card">
        <div class="comment-avatar {{ $isAuthorSuperAdmin ? 'comment-avatar-admin' : '' }}" aria-hidden="true">{{ mb_substr($commentUser?->name ?: 'G', 0, 1) }}</div>
        <div class="comment-content">
            <div class="comment-byline">
                <strong>{{ $commentUser?->name ?: 'Guest' }}</strong>
                @if($isAuthorSuperAdmin)<span class="comment-role-badge">Mentawai Surf Journey team</span>@endif
                <span>{{ $comment->created_at->format('M d, Y · H:i') }}</span>
            </div>
            <p class="comment-body">{{ $comment->body }}</p>
            @auth
                @if(auth()->user()->hasAnyRole(['guest', 'super-admin']))
                    <details class="reply-details">
                        <summary><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 15 4 10l5-5M4 10h9a7 7 0 0 1 7 7v2"/></svg> Reply</summary>
                        <form action="{{ route('journal.comment', $post) }}" method="POST" class="comment-form comment-reply-form" data-spa>
                            @csrf
                            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                            <label class="sr-only" for="reply-{{ $comment->id }}">Reply to {{ $commentUser?->name ?: 'guest' }}</label>
                            <textarea name="body" id="reply-{{ $comment->id }}" rows="3" maxlength="2000" required placeholder="Write a thoughtful reply…"></textarea>
                            <div class="reply-form-actions"><span>Replying as {{ auth()->user()->name }}</span><button class="button button-dark button-small" type="submit">Post reply <span>↗</span></button></div>
                        </form>
                    </details>
                @endif
            @endauth
        </div>
    </div>
    @if($comment->replies->isNotEmpty())
        <div class="comment-replies">
            @foreach($comment->replies as $reply)
                @include('journal.partials.comment', ['comment' => $reply, 'post' => $post, 'depth' => $depth + 1])
            @endforeach
        </div>
    @endif
</article>
