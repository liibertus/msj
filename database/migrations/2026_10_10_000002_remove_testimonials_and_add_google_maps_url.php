<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('site_settings') && ! DB::table('site_settings')->where('key', 'google_maps_url')->exists()) {
            DB::table('site_settings')->insert([
                'key' => 'google_maps_url',
                'value' => 'https://maps.app.goo.gl/vKP71byBUVSLfhij8',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // The homepage CTA no longer has editable review copy or manually managed testimonials.
        if (Schema::hasTable('site_settings')) {
            DB::table('site_settings')->whereIn('key', ['reviews_eyebrow', 'reviews_title', 'reviews_intro'])->delete();
        }

        // Remove the legacy manual testimonial store. Homepage only links to the original Google Maps listing.
        Schema::dropIfExists('testimonials');
    }

    public function down(): void
    {
        // Intentionally do not recreate deleted testimonial content or overwrite an administrator-managed Maps URL.
    }
};
