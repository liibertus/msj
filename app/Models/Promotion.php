<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promotion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'package_id', 'description', 'starts_at', 'ends_at',
        'image_path', 'terms_conditions', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'terms_conditions' => 'array',
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(SurfPackage::class, 'package_id');
    }

    public function scopeCurrentlyActive(Builder $query): Builder
    {
        $now = now();

        return $query
            ->where('is_active', true)
            ->where(fn (Builder $builder) => $builder->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn (Builder $builder) => $builder->whereNull('ends_at')->orWhere('ends_at', '>=', $now))
            ->whereHas('package', fn (Builder $builder) => $builder->where('is_published', true));
    }

    /** The price shown in the Packages & Rates card for the selected package. */
    public function currentPrice(): float
    {
        return $this->package?->displayPrice() ?? 0.0;
    }

    /** A crossed-out price exists only when the selected package has a valid normal/sale pair. */
    public function originalPrice(): ?float
    {
        return $this->package?->crossedOutPrice();
    }

    /** The saving is derived from package prices; null means there is no genuine sale. */
    public function discountAmount(): ?float
    {
        $originalPrice = $this->originalPrice();
        if ($originalPrice === null) {
            return null;
        }

        $amount = round($originalPrice - $this->currentPrice(), 2);

        return $amount > 0 ? $amount : null;
    }

    public function discountLabel(): ?string
    {
        $amount = $this->discountAmount();

        return $amount === null ? null : 'SAVE €'.number_format($amount, 0);
    }

    public function statusLabel(): string
    {
        if (! $this->is_active) return 'Disabled';
        if ($this->starts_at && $this->starts_at->isFuture()) return 'Scheduled';
        if ($this->ends_at && $this->ends_at->isPast()) return 'Expired';
        if (! $this->package || ! $this->package->is_published) return 'Package disabled';

        return 'Active';
    }
}
