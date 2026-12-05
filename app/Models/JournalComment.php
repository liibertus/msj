<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class JournalComment extends Model
{
    use SoftDeletes;

    protected $fillable = ['journal_post_id', 'user_id', 'parent_id', 'body', 'is_approved'];
    protected $attributes = ['is_approved' => true];

    protected function casts(): array
    {
        return ['is_approved' => 'boolean'];
    }

    public function post(): BelongsTo { return $this->belongsTo(JournalPost::class, 'journal_post_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function parent(): BelongsTo { return $this->belongsTo(self::class, 'parent_id'); }
    public function replies(): HasMany { return $this->hasMany(self::class, 'parent_id')->where('is_approved', true)->oldest(); }
    public function activityNotifications(): HasMany { return $this->hasMany(JournalActivityNotification::class, 'journal_comment_id'); }
}
