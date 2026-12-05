<?php

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;

if (! function_exists('site_setting')) {
    function site_setting(string $key, mixed $default = null): mixed
    {
        return SiteSetting::getValue($key, $default);
    }
}

if (! function_exists('content_image')) {
    function content_image(?string $path, string $fallback = ''): string
    {
        $placeholder = asset('images/mentawai-upload-placeholder.svg');
        if (! $path) return $fallback ?: $placeholder;
        // Remote image URLs are intentionally blocked: all CMS-managed imagery must be uploaded locally.
        if (preg_match('/^(https?:)?\/\//i', $path)) return $fallback ?: $placeholder;
        // If a saved path points to a missing/deleted file, render the branded local artwork instead of a broken image.
        if (! Storage::disk('public')->exists($path)) return $fallback ?: $placeholder;
        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('site_lines')) {
    function site_lines(string $key, mixed $default = ''): string
    {
        return str_replace(['\\r\\n', '\\n', '\\r'], ["\n", "\n", "\n"], (string) site_setting($key, $default));
    }
}


if (! function_exists('social_platform_from_url')) {
    function social_platform_from_url(?string $url): string
    {
        $host = strtolower((string) parse_url((string) $url, PHP_URL_HOST));
        $host = preg_replace('/^www\./', '', $host);
        $domains = [
            'instagram.com' => 'instagram', 'facebook.com' => 'facebook', 'fb.com' => 'facebook',
            'tiktok.com' => 'tiktok', 'youtube.com' => 'youtube', 'youtu.be' => 'youtube',
            'x.com' => 'x', 'twitter.com' => 'x', 'wa.me' => 'whatsapp', 'whatsapp.com' => 'whatsapp',
            'linkedin.com' => 'linkedin', 'pinterest.com' => 'pinterest', 'threads.net' => 'threads',
            't.me' => 'telegram', 'telegram.me' => 'telegram', 'telegram.org' => 'telegram',
            'twitch.tv' => 'twitch', 'discord.com' => 'discord', 'discord.gg' => 'discord',
            'snapchat.com' => 'snapchat', 'spotify.com' => 'spotify',
        ];
        foreach ($domains as $domain => $platform) {
            if ($host === $domain || str_ends_with($host, '.'.$domain)) return $platform;
        }
        return $host !== '' ? 'website' : 'website';
    }
}

if (! function_exists('social_platform_label')) {
    function social_platform_label(string $platform): string
    {
        return [
            'instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok',
            'youtube' => 'YouTube', 'x' => 'X', 'whatsapp' => 'WhatsApp', 'linkedin' => 'LinkedIn',
            'pinterest' => 'Pinterest', 'threads' => 'Threads', 'telegram' => 'Telegram',
            'twitch' => 'Twitch', 'discord' => 'Discord', 'snapchat' => 'Snapchat',
            'spotify' => 'Spotify', 'website' => 'Website',
        ][$platform] ?? 'Website';
    }
}

if (! function_exists('site_social_links')) {
    /** @return array<int, array{url:string, platform:string, label:string}> */
    function site_social_links(): array
    {
        $stored = site_setting('social_links', null);
        $hasDynamicSetting = $stored !== null;
        if (is_string($stored)) {
            $stored = json_decode($stored, true);
        }
        if (! is_array($stored)) $stored = [];

        // Compatibility fallback for sites where the dynamic setting has not been created yet.
        if (! $hasDynamicSetting) {
            foreach (['instagram_url', 'facebook_url'] as $legacyKey) {
                $legacyUrl = trim((string) site_setting($legacyKey, ''));
                if (filter_var($legacyUrl, FILTER_VALIDATE_URL) && strtolower((string) parse_url($legacyUrl, PHP_URL_SCHEME)) === 'https') {
                    $stored[] = ['url' => $legacyUrl];
                }
            }
        }

        $result = [];
        $seen = [];
        foreach ($stored as $item) {
            if (! is_array($item)) continue;
            $url = trim((string) ($item['url'] ?? ''));
            if (! filter_var($url, FILTER_VALIDATE_URL) || strtolower((string) parse_url($url, PHP_URL_SCHEME)) !== 'https' || isset($seen[$url])) continue;
            $platform = social_platform_from_url($url);
            $result[] = ['url' => $url, 'platform' => $platform, 'label' => social_platform_label($platform)];
            $seen[$url] = true;
        }
        return $result;
    }
}

if (! function_exists('public_phone_display')) {
    function public_phone_display(?string $phone): string
    {
        $phone = trim((string) $phone);
        if ($phone === '') return '+62 823-1550-9025';
        $digits = preg_replace('/\D+/', '', $phone);
        if ($digits === '') return '+62 823-1550-9025';
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (! str_starts_with($digits, '62') && ! str_starts_with($phone, '+')) {
            $digits = '62'.$digits;
        }
        if ($digits === '6282315509025') return '+62 823-1550-9025';
        return '+'.$digits;
    }
}

if (! function_exists('public_phone_e164')) {
    function public_phone_e164(?string $phone): string
    {
        return '+'.preg_replace('/\D+/', '', ltrim(public_phone_display($phone), '+'));
    }
}
