<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $settings = Cache::rememberForever('msj.site_settings', fn () => static::query()->pluck('value', 'key')->all());
        return $settings[$key] ?? $default;
    }

    public static function allValues(): array
    {
        return Cache::rememberForever('msj.site_settings', fn () => static::query()->pluck('value', 'key')->all());
    }

    public static function putValue(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => is_scalar($value) || $value === null ? (string) $value : json_encode($value)]);
        Cache::forget('msj.site_settings');
    }
}
