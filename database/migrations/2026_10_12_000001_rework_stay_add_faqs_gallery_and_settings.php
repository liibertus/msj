<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('facilities')) {
            Schema::table('facilities', function (Blueprint $table) {
                if (! Schema::hasColumn('facilities', 'guest_capacity')) {
                    $table->unsignedSmallInteger('guest_capacity')->nullable()->after('description');
                }
                if (! Schema::hasColumn('facilities', 'room_size')) {
                    $table->string('room_size', 120)->nullable()->after('guest_capacity');
                }
                if (! Schema::hasColumn('facilities', 'highlights')) {
                    $table->longText('highlights')->nullable()->after('room_size');
                }
            });

            $categoryMap = [
                'Speedboat & Transfers' => 'Transfers & Boats',
                'Wi-Fi & Connectivity' => 'Connectivity',
                'Surfing & Equipment' => 'Surf Facilities',
                'Common Areas' => 'Shared Spaces',
            ];
            foreach ($categoryMap as $from => $to) {
                DB::table('facilities')->where('category', $from)->update(['category' => $to]);
            }
        }

        if (! Schema::hasTable('faqs')) {
            Schema::create('faqs', function (Blueprint $table) {
                $table->id();
                $table->string('title', 220);
                $table->string('slug', 220)->unique();
                $table->string('category', 100)->nullable()->index();
                $table->longText('body');
                $table->boolean('is_published')->default(true)->index();
                $table->softDeletes();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('gallery_items')) {
            Schema::create('gallery_items', function (Blueprint $table) {
                $table->id();
                $table->string('title', 180);
                $table->string('slug', 200)->unique();
                $table->string('media_type', 12)->default('image')->index();
                $table->text('caption')->nullable();
                $table->string('alt_text', 250)->nullable();
                $table->string('image_path', 2048)->nullable();
                $table->string('video_path', 2048)->nullable();
                $table->string('poster_path', 2048)->nullable();
                $table->boolean('is_published')->default(true)->index();
                $table->softDeletes();
                $table->timestamps();
            });
        }

        $defaults = [
            'stay_hero_eyebrow' => 'STAY, REST & RESET',
            'stay_hero_title' => 'A place to recharge between waves.',
            'stay_hero_body' => 'Explore the accommodation and shared spaces available through our local hosting partner, Bankvault Mentawai Surf Camp. Room details and guest capacity are confirmed for each booking.',
            'stay_hero_image_url' => '',
            'stay_intro' => 'A comfortable base makes a surf trip feel complete. Explore the room and shared-space information below, then ask us to confirm the exact setup for your travel dates.',
            'stay_capacity_title' => 'Room for your surf crew.',
            'stay_capacity_body' => 'The camp accommodates up to 8 guests across 2 bedrooms, with 4 beds in each bedroom and a toilet inside each room. Final room allocation is confirmed with Bankvault Mentawai Surf Camp for your dates.',
            'stay_max_guest_capacity' => '8',
            'stay_bedroom_count' => '2',
            'stay_beds_per_room' => '4',
            'stay_ensuite_toilet' => 'Yes — toilet inside each bedroom',
            'stay_parallax_title' => 'Slow down. Settle in. Chase the next swell.',
            'stay_parallax_body' => 'Tell us your dates and group size so we can check the most suitable accommodation arrangement with the host.',
            'stay_parallax_image_url' => '',
            'stay_note_title' => 'Know what is included before you arrive.',
            'stay_note_body' => 'Room configuration, bathroom arrangements, meals, connectivity and transfers can vary. We confirm the actual inclusions in your written offer.',
            'stay_seo_title' => 'Stay & Accommodation in Mentawai | Mentawai Surf Journey',
            'stay_seo_description' => 'Explore accommodation details, room capacities and shared spaces at Bankvault Mentawai Surf Camp before planning your Mentawai surf trip.',
            'faq_hero_eyebrow' => 'GOOD QUESTIONS, CLEAR ANSWERS',
            'faq_hero_title' => 'Before you make the trip.',
            'faq_hero_body' => 'Find practical answers about packages, travel arrangements, accommodation and booking with Mentawai Surf Journey and our local host.',
            'faq_hero_image_url' => '',
            'faq_intro' => 'Every trip depends on dates, conditions and confirmed arrangements. If a detail is important to you, ask us before making non-refundable travel plans.',
            'faq_cta_title' => 'Still have a question?',
            'faq_cta_body' => 'Tell us what you need to know and we will check the details with the local host.',
            'faq_seo_title' => 'Mentawai Surf Trip FAQs | Mentawai Surf Journey',
            'faq_seo_description' => 'Answers to common questions about Mentawai surf packages, accommodation, transfers, dates and booking.',
            'gallery_hero_eyebrow' => 'A LOOK AT THE ISLAND LIFE',
            'gallery_hero_title' => 'Moments from the Mentawai escape.',
            'gallery_hero_body' => 'Explore photos and videos shared for Mentawai Surf Journey. Media is uploaded and managed locally through our CMS.',
            'gallery_hero_image_url' => '',
            'gallery_intro' => 'A visual journal of the places, stay and surf-trip moments that make a Mentawai escape memorable.',
            'gallery_images_title' => 'Frames from the islands.',
            'gallery_images_body' => 'Browse the photo gallery.',
            'gallery_videos_title' => 'Watch the experience.',
            'gallery_videos_body' => 'See video highlights from the trip and camp.',
            'gallery_parallax_title' => 'Let the ocean set the pace.',
            'gallery_parallax_body' => 'When you are ready to plan your own escape, tell us your dates and group size.',
            'gallery_parallax_image_url' => '',
            'gallery_seo_title' => 'Mentawai Surf Journey Photo & Video Gallery',
            'gallery_seo_description' => 'Explore photo and video highlights for your Mentawai surf trip with Mentawai Surf Journey and its local hosting partner.',
        ];

        $legacyMap = [
            'stay_hero_eyebrow' => 'facilities_hero_eyebrow',
            'stay_hero_title' => 'facilities_hero_title',
            'stay_hero_body' => 'facilities_hero_body',
            'stay_hero_image_url' => 'facilities_hero_image_url',
            'stay_intro' => 'facilities_intro',
            'stay_note_title' => 'facilities_note_title',
            'stay_note_body' => 'facilities_note_body',
            'stay_seo_title' => 'facilities_seo_title',
            'stay_seo_description' => 'facilities_seo_description',
        ];
        foreach ($defaults as $key => $default) {
            $exists = Schema::hasTable('site_settings') ? DB::table('site_settings')->where('key', $key)->exists() : false;
            if ($exists) continue;
            $value = $default;
            if (isset($legacyMap[$key]) && Schema::hasTable('site_settings')) {
                $legacy = DB::table('site_settings')->where('key', $legacyMap[$key])->value('value');
                if (is_string($legacy) && trim($legacy) !== '') $value = $legacy;
            }
            if (Schema::hasTable('site_settings')) {
                DB::table('site_settings')->insert(['key' => $key, 'value' => $value, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('faqs');
        if (Schema::hasTable('facilities')) {
            Schema::table('facilities', function (Blueprint $table) {
                foreach (['guest_capacity', 'room_size', 'highlights'] as $column) {
                    if (Schema::hasColumn('facilities', $column)) $table->dropColumn($column);
                }
            });
        }
    }
};
