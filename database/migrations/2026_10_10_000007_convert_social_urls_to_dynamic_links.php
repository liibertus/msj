<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) return;

        $existing = DB::table('site_settings')->where('key', 'social_links')->value('value');
        $decoded = is_string($existing) ? json_decode($existing, true) : null;
        if (is_array($decoded) && count($decoded) > 0) return;

        $links = [];
        foreach (['instagram_url', 'facebook_url'] as $key) {
            $url = trim((string) DB::table('site_settings')->where('key', $key)->value('value'));
            if (! filter_var($url, FILTER_VALIDATE_URL) || strtolower((string) parse_url($url, PHP_URL_SCHEME)) !== 'https') continue;
            $host = strtolower((string) parse_url($url, PHP_URL_HOST));
            $host = preg_replace('/^www\./', '', $host);
            $platform = $host === 'instagram.com' || str_ends_with($host, '.instagram.com') ? 'instagram' : ($host === 'facebook.com' || str_ends_with($host, '.facebook.com') || $host === 'fb.com' ? 'facebook' : 'website');
            $label = ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'website' => 'Website'][$platform];
            $links[] = ['url' => $url, 'platform' => $platform, 'label' => $label];
        }
        if ($links === []) return;

        DB::table('site_settings')->updateOrInsert(
            ['key' => 'social_links'],
            ['value' => json_encode($links, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), 'updated_at' => now(), 'created_at' => now()]
        );
    }

    public function down(): void
    {
        // Keep the migrated social links; reverting could discard new links added by the site owner.
    }
};
