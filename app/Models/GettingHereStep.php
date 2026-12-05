<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GettingHereStep extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'step_number', 'title', 'slug', 'stage_label', 'location', 'description',
        'travel_tip', 'image_path', 'is_published',
    ];

    protected function casts(): array
    {
        return ['step_number' => 'integer', 'is_published' => 'boolean'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
