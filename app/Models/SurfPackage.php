<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SurfPackage extends Model
{
    use SoftDeletes;

    protected $table = 'surf_packages';

    protected $fillable = [
        'title', 'slug', 'price_eur', 'regular_price_eur', 'sale_price_eur', 'duration_label',
        'badge', 'description', 'features', 'image_path', 'seo_title', 'seo_description', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'price_eur' => 'decimal:2',
            'regular_price_eur' => 'decimal:2',
            'sale_price_eur' => 'decimal:2',
            'features' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /** Price displayed on the public package card before a separate promotion is applied. */
    public function displayPrice(): float
    {
        if ($this->sale_price_eur !== null && $this->regular_price_eur !== null) {
            return (float) $this->sale_price_eur;
        }

        if ($this->regular_price_eur !== null) {
            return (float) $this->regular_price_eur;
        }

        return (float) $this->price_eur;
    }

    /** Return the struck-through price only when both optional prices form a valid sale pair. */
    public function crossedOutPrice(): ?float
    {
        if ($this->regular_price_eur === null || $this->sale_price_eur === null) return null;

        $normal = (float) $this->regular_price_eur;
        $sale = (float) $this->sale_price_eur;

        return $normal > $sale ? $normal : null;
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class, 'package_id');
    }
}
