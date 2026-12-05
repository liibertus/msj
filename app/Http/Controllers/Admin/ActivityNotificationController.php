<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JournalActivityNotification;
use Illuminate\Http\RedirectResponse;

class ActivityNotificationController extends Controller
{
    public function markRead(JournalActivityNotification $notification): RedirectResponse
    {
        if (! $notification->read_at) {
            $notification->forceFill(['read_at' => now()])->save();
        }

        $post = $notification->post;
        if (! $post || $post->trashed()) {
            return redirect()->route('admin.dashboard')->with('error', 'The article connected to this activity is no longer available.');
        }

        $focus = $notification->journal_comment_id
            ? '?focus_comment='.$notification->journal_comment_id
            : '?focus_engagement=1';

        return redirect()->to(route('journal.show', $post->slug).$focus);
    }
}
