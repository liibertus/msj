<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JournalPost extends Model
{
    use SoftDeletes;
    protected $fillable = ['user_id', 'title', 'slug', 'excerpt', 'body', 'image_path', 'youtube_url', 'seo_title', 'seo_description', 'published_at', 'is_published', 'views_count', 'shares_count'];
    protected function casts(): array { return ['published_at' => 'datetime', 'is_published' => 'boolean', 'views_count' => 'integer', 'shares_count' => 'integer']; }
    public function scopePublished(Builder $query): Builder { return $query->where('is_published', true)->where(fn (Builder $builder) => $builder->whereNull('published_at')->orWhere('published_at', '<=', now())); }
    public function comments() { return $this->hasMany(JournalComment::class); }
    public function approvedComments() { return $this->comments()->where('is_approved', true)->latest(); }
    public function likes() { return $this->hasMany(JournalLike::class); }
    public function author() { return $this->belongsTo(User::class, 'user_id'); }

    public function youtubeEmbedUrl(): ?string
    {
        $url = trim((string) $this->youtube_url);
        if ($url === '') return null;
        $parts = parse_url($url);
        $host = strtolower((string) ($parts['host'] ?? ''));
        $id = null;
        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $id = trim((string) ($parts['path'] ?? ''), '/');
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
            parse_str((string) ($parts['query'] ?? ''), $query);
            $path = trim((string) ($parts['path'] ?? ''), '/');
            if (str_starts_with($path, 'embed/')) $id = substr($path, 6);
            elseif (str_starts_with($path, 'shorts/')) $id = substr($path, 7);
            else $id = $query['v'] ?? null;
        }
        if (!is_string($id) || !preg_match('/^[A-Za-z0-9_-]{6,}$/', $id)) return null;
        return 'https://www.youtube-nocookie.com/embed/'.$id;
    }
}
