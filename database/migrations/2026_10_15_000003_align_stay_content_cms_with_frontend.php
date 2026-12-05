<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) return;

        $defaults = [
            'stay_intro_eyebrow' => 'YOUR BASE BETWEEN SWELLS',
            'stay_intro_title' => 'A stay that lets you reset.',
            'stay_host_label' => 'ACCOMMODATION HOST',
            'stay_capacity_eyebrow' => 'GROUP CAPACITY',
            'stay_capacity_metric_label' => 'MAXIMUM GUESTS / STAY',
            'stay_room_summary' => 'Separate sleeping rooms for your surf crew.',
            'stay_bedroom_unit_label' => 'bedrooms',
            'stay_beds_per_room_label' => 'beds per bedroom',
            'stay_beds_summary' => 'beds in total across the accommodation.',
            'stay_ensuite_title' => 'Ensuite toilet',
            'stay_detail_eyebrow' => 'ROOMS, SPACES & DETAILS',
            'stay_detail_title' => 'A closer look at your stay.',
            'stay_detail_body' => 'Explore room and shared-space details managed through our CMS. Final arrangements are confirmed in your written trip plan.',
            'stay_card_capacity_label' => 'GUEST CAPACITY',
            'stay_card_room_label' => 'ROOM / CONFIGURATION',
            'stay_parallax_eyebrow' => 'THE ISLANDS SET THE PACE',
        ];

        foreach ($defaults as $key => $value) {
            if (! DB::table('site_settings')->where('key', $key)->exists()) {
                DB::table('site_settings')->insert([
                    'key' => $key,
                    'value' => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // These are editable CMS settings; deliberately retain them on rollback to avoid deleting administrator content.
    }
};
