<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('site_settings')
            ->where('key', 'reviews_eyebrow')
            ->where('value', 'NOTES FROM THE ROAD')
            ->update(['value' => 'GOOGLE MAPS REVIEWS']);

        DB::table('site_settings')
            ->where('key', 'reviews_intro')
            ->where('value', 'Reviews are published when provided and approved. Any external review source is credited on the card.')
            ->update(['value' => 'Live reviews from the Bankvault Mentawai Surf Camp Google Maps listing. Reviews are shown in Google’s default relevance order.']);
    }

    public function down(): void
    {
        // Do not revert editor-managed website copy when rolling back this integration.
    }
};
