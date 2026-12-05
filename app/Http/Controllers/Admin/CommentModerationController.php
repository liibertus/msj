<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JournalComment;

class CommentModerationController extends Controller
{
    public function index()
    {
        // Comments are published immediately. This screen is now for following
        // the conversation and replying as the super-admin, not moderation.
        $comments = JournalComment::query()
            ->with(['user', 'post', 'parent.user'])
            ->whereHas('post')
            ->latest()
            ->paginate(20);

        return view('admin.comments', compact('comments'));
    }
}
