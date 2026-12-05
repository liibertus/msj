<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Destination extends Model
{
    use SoftDeletes;
    protected $fillable = ['title', 'slug', 'location', 'excerpt', 'description', 'image_path', 'seo_title', 'seo_description', 'is_published'];
    protected function casts(): array { return ['is_published' => 'boolean']; }
    public function scopePublished(Builder $query): Builder { return $query->where('is_published', true); }
}
