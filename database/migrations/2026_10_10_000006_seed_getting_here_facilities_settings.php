<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $now = now();
        $settings = [
            'getting_here_hero_eyebrow' => 'THE ROUTE TO THE ISLANDS',
            'getting_here_hero_title' => 'Getting here,\nstep by step.',
            'getting_here_hero_body' => 'From your arrival in Padang to Bankvault Mentawai Surf Camp, use this guide as a starting point and confirm each travel detail for your dates.',
            'getting_here_hero_image_url' => '',
            'getting_here_intro' => 'The journey to the Mentawai Islands usually involves more than one leg. Follow these steps as a planning guide, then confirm current schedules, transfer points, tickets and pick-up arrangements with your booking contact before departure.',
            'getting_here_planning_note_title' => 'Confirm before you travel',
            'getting_here_planning_note_body' => 'Departure schedules, ports, transfer methods and travel times can change. Your written booking confirmation and the local host’s instructions for your travel dates take priority over general guidance on this page.',
            'getting_here_seo_title' => 'Getting to Bankvault Mentawai Surf Camp | Mentawai Surf Journey',
            'getting_here_seo_description' => 'Follow a practical step-by-step travel guide from Padang to Bankvault Mentawai Surf Camp in the Mentawai Islands.',
            'facilities_hero_eyebrow' => 'STAY, REST & RESET',
            'facilities_hero_title' => 'The details that\nmake the stay.',
            'facilities_hero_body' => 'Explore photos and details of facilities and amenities offered by Bankvault Mentawai Surf Camp. Availability is confirmed for your selected dates.',
            'facilities_hero_image_url' => '',
            'facilities_intro' => 'Browse the facilities published by the host and check each description carefully. If an amenity matters to your trip, ask us to confirm its availability and any additional cost before booking.',
            'facilities_note_title' => 'A clear picture before you book',
            'facilities_note_body' => 'Facilities and services shown here are published after review. Room allocation, meals, boat transfers, Wi-Fi coverage and other amenities should be reconfirmed with Bankvault for your exact dates and package.',
            'facilities_seo_title' => 'Bankvault Mentawai Surf Camp Facilities & Amenities | Mentawai Surf Journey',
            'facilities_seo_description' => 'Explore photos and descriptions of surf camp rooms, dining, transfers and amenities. Confirm details with the local host before booking.',
        ];

        foreach ($settings as $key => $value) {
            DB::table('site_settings')->insertOrIgnore([
                'key' => $key,
                'value' => $value,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        // Keep site settings on rollback to avoid deleting changes made by an administrator.
    }
};
