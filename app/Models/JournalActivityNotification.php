<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JournalActivityNotification extends Model
{
    protected $fillable = ['activity_type', 'actor_id', 'journal_post_id', 'journal_comment_id', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(JournalPost::class, 'journal_post_id');
    }

    public function comment(): BelongsTo
    {
        return $this->belongsTo(JournalComment::class, 'journal_comment_id');
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }
}
