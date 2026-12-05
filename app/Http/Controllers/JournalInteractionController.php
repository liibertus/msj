<?php

namespace App\Http\Controllers;

use App\Models\JournalActivityNotification;
use App\Models\JournalComment;
use App\Models\JournalLike;
use App\Models\JournalPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JournalInteractionController extends Controller
{
    public function like(Request $request, JournalPost $post)
    {
        abort_unless($post->is_published && (! $post->published_at || $post->published_at->isPast()), 404);
        abort_unless($request->user()->hasRole('guest'), 403);

        $like = JournalLike::query()
            ->where('journal_post_id', $post->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($like) {
            $like->delete();
        } else {
            JournalLike::create(['journal_post_id' => $post->id, 'user_id' => $request->user()->id]);
            JournalActivityNotification::create([
                'activity_type' => 'like',
                'actor_id' => $request->user()->id,
                'journal_post_id' => $post->id,
            ]);
        }

        return redirect()->to(route('journal.show', $post->slug).'?focus_engagement=1');
    }

    public function share(Request $request, JournalPost $post)
    {
        abort_unless($post->is_published && (! $post->published_at || $post->published_at->isPast()), 404);

        // Sharing changes only the counter, not the article's updated_at editorial timestamp.
        DB::table('journal_posts')->where('id', $post->getKey())->increment('shares_count');

        return response()->json(['shares_count' => (int) $post->fresh()->shares_count]);
    }

    public function comment(Request $request, JournalPost $post)
    {
        abort_unless($post->is_published && (! $post->published_at || $post->published_at->isPast()), 404);
        abort_unless($request->user()->hasAnyRole(['guest', 'super-admin']), 403);

        $data = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:2000'],
            'parent_id' => ['nullable', 'integer'],
        ]);

        $parent = null;
        if (! empty($data['parent_id'])) {
            $parent = $post->comments()
                ->whereKey((int) $data['parent_id'])
                ->where('is_approved', true)
                ->firstOrFail();
        }

        $comment = JournalComment::create([
            'journal_post_id' => $post->id,
            'user_id' => $request->user()->id,
            'parent_id' => $parent?->id,
            'body' => $data['body'],
            'is_approved' => true,
        ]);

        if ($request->user()->hasRole('guest')) {
            JournalActivityNotification::create([
                'activity_type' => 'comment',
                'actor_id' => $request->user()->id,
                'journal_post_id' => $post->id,
                'journal_comment_id' => $comment->id,
            ]);
        }

        // The comment is public immediately; no success alert or approval workflow.
        return redirect()->to(route('journal.show', $post->slug).'?focus_comment='.$comment->id);
    }
}
