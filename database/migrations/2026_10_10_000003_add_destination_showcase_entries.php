<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('destinations')) {
            return;
        }

        // Three starter guides are provided by DemoContentSeeder. Add enough additional guides
        // for the homepage's four-card continuous carousel to have a useful loop (eight total).
        $alreadyPublished = DB::table('destinations')
            ->where('is_published', true)
            ->whereNull('deleted_at')
            ->count();
        $requiredAdditional = max(0, 8 - max(3, $alreadyPublished));

        $guides = [
            [
                'title' => 'Siberut Island',
                'slug' => 'siberut-island',
                'location' => 'Mentawai Islands, West Sumatra, Indonesia',
                'excerpt' => 'Explore travel considerations for Siberut and confirm the most suitable route, transfer timing and local arrangements before your stay.',
                'description' => 'Siberut is one of the principal islands in the Mentawai Islands group. The practical details of reaching a destination, local transfer options and surf access depend on your dates and the operating area of your host. Confirm the current route and arrangements before booking.',
                'seo_title' => 'Siberut Island Travel Guide | Mentawai Surf Journey',
                'seo_description' => 'Explore a practical travel guide to Siberut Island and confirm local transfers and trip arrangements for your Mentawai stay.',
            ],
            [
                'title' => 'Sipora Island',
                'slug' => 'sipora-island',
                'location' => 'Mentawai Islands, West Sumatra, Indonesia',
                'excerpt' => 'Use this island guide as a starting point for checking connections, seasonal conditions and itinerary options with a local host.',
                'description' => 'Sipora is one of the main islands of the Mentawai archipelago. Travel duration, transport schedules and suitable surf plans vary with dates and conditions, so confirm current arrangements directly with the local host for your proposed trip.',
                'seo_title' => 'Sipora Island Travel Guide | Mentawai Surf Journey',
                'seo_description' => 'Plan ahead with this Sipora Island travel guide and confirm route, transport and surf-trip arrangements with your local host.',
            ],
            [
                'title' => 'North Pagai Island',
                'slug' => 'north-pagai-island',
                'location' => 'Mentawai Islands, West Sumatra, Indonesia',
                'excerpt' => 'Learn what to confirm before planning travel across the southern part of the Mentawai archipelago.',
                'description' => 'North Pagai forms part of the Mentawai Islands. This overview is a starting point rather than a promise of access to any particular surf break or accommodation. Ask the local operator to confirm whether your dates and preferred itinerary are suitable.',
                'seo_title' => 'North Pagai Island Travel Guide | Mentawai Surf Journey',
                'seo_description' => 'Explore North Pagai Island planning notes and confirm travel access and trip logistics with the local operator.',
            ],
            [
                'title' => 'South Pagai Island',
                'slug' => 'south-pagai-island',
                'location' => 'Mentawai Islands, West Sumatra, Indonesia',
                'excerpt' => 'Review essential planning notes and check travel logistics and availability for your intended dates.',
                'description' => 'South Pagai is part of the Mentawai archipelago. Local transport, surf access and accommodation options depend on the exact itinerary and provider arrangements. Confirm costs, transport details and inclusions in writing before making a booking.',
                'seo_title' => 'South Pagai Island Travel Guide | Mentawai Surf Journey',
                'seo_description' => 'Read South Pagai Island travel-planning notes and verify route, availability and inclusions before your Mentawai trip.',
            ],
            [
                'title' => 'Masokut Island Area',
                'slug' => 'masokut-island-area',
                'location' => 'Mentawai Islands, West Sumatra, Indonesia',
                'excerpt' => 'Ask about the local host’s operating area and confirm the transfer and surf arrangements that apply to your dates.',
                'description' => 'Masokut and the surrounding island area are part of the wider Mentawai surf-travel context. This guide does not promise any specific break, transfer or service. Confirm location-specific access, conditions and inclusions with Bankvault Mentawai Surf Camp before finalising your plans.',
                'seo_title' => 'Masokut Island Area Guide | Mentawai Surf Journey',
                'seo_description' => 'Learn what to confirm for a Masokut-area surf trip, including local access and services for your dates.',
            ],
        ];

        $now = now();
        $inserted = 0;
        foreach ($guides as $guide) {
            if ($inserted >= $requiredAdditional) {
                break;
            }
            if (DB::table('destinations')->where('slug', $guide['slug'])->exists()) {
                continue;
            }

            DB::table('destinations')->insert([
                ...$guide,
                'image_path' => null,
                'is_published' => true,
                'deleted_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $inserted++;
        }
    }

    public function down(): void
    {
        // Keep destination content in place on rollback so administrator edits and uploads are not lost.
    }
};
