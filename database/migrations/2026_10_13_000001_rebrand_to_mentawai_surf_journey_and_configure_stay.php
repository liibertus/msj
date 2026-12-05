<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $now = now();

        // Rebrand persisted CMS copy, preserving unrelated edits and social profile URLs.
        if (Schema::hasTable('site_settings')) {
            foreach (DB::table('site_settings')->get(['id', 'key', 'value']) as $setting) {
                if (! is_string($setting->value)) {
                    continue;
                }

                $value = str_replace(
                    [
                        'MENTAWAI SURF ESCAPE',
                        'Mentawai Surf Escape',
                        'Mentawai surf escape',
                        'mentawai surf escape',
                        'mentawaisurfescape@gmail.com',
                        'admin@mentawaisurfescape.com',
                    ],
                    [
                        'MENTAWAI SURF JOURNEY',
                        'Mentawai Surf Journey',
                        'Mentawai Surf journey',
                        'mentawai surf journey',
                        'mentawaisurfjourney@gmail.com',
                        'mentawaisurfjourney@gmail.com',
                    ],
                    $setting->value,
                );

                if ($setting->key === 'contact_email') {
                    $value = 'mentawaisurfjourney@gmail.com';
                } elseif ($setting->key === 'hero_subtitle') {
                    $value = 'Plan your surf trip with Mentawai Surf Journey. Local hosting and on-island services are provided by Bankvault Mentawai Surf Camp.';
                } elseif ($setting->key === 'footer_note') {
                    $value = 'Local hosting and on-island services are provided by Bankvault Mentawai Surf Camp. Booking enquiries and trip planning are handled through Mentawai Surf Journey.';
                }

                if ($value !== $setting->value) {
                    DB::table('site_settings')->where('id', $setting->id)->update(['value' => $value, 'updated_at' => $now]);
                }
            }

            $staySettings = [
                'stay_max_guest_capacity' => '8',
                'stay_bedroom_count' => '2',
                'stay_beds_per_room' => '4',
                'stay_ensuite_toilet' => 'Yes — toilet inside each bedroom',
                'stay_capacity_title' => 'Room for your surf crew.',
                'stay_capacity_body' => 'The camp accommodates up to 8 guests across 2 bedrooms, with 4 beds in each bedroom and a toilet inside each room. Final room allocation is confirmed with Bankvault Mentawai Surf Camp for your dates.',
                'hero_subtitle' => 'Plan your surf trip with Mentawai Surf Journey. Local hosting and on-island services are provided by Bankvault Mentawai Surf Camp.',
                'contact_email' => 'mentawaisurfjourney@gmail.com',
                'seo_default_title' => 'Mentawai Surf Journey | Surf Trips in the Mentawai Islands',
                'footer_note' => 'Local hosting and on-island services are provided by Bankvault Mentawai Surf Camp. Booking enquiries and trip planning are handled through Mentawai Surf Journey.',
            ];

            foreach ($staySettings as $key => $value) {
                if (DB::table('site_settings')->where('key', $key)->exists()) {
                    DB::table('site_settings')->where('key', $key)->update(['value' => $value, 'updated_at' => $now]);
                } else {
                    DB::table('site_settings')->insert(['key' => $key, 'value' => $value, 'created_at' => $now, 'updated_at' => $now]);
                }
            }
        }

        // Rebrand persisted CMS records (SEO fields, descriptions, article copy, promotion copy, etc.).
        // Social media profile URLs are intentionally left unchanged because the new account handles
        // have not been specified; only visible brand text and the contact email are changed.
        $contentTables = ['destinations', 'surf_packages', 'journal_posts', 'promotions', 'facilities', 'faqs', 'getting_here_steps', 'gallery_items', 'inquiries', 'comments'];
        $textReplacements = [
            'MENTAWAI SURF ESCAPE' => 'MENTAWAI SURF JOURNEY',
            'Mentawai Surf Escape' => 'Mentawai Surf Journey',
            'Mentawai surf escape' => 'Mentawai surf journey',
            'mentawai surf escape' => 'mentawai surf journey',
            'mentawaisurfescape@gmail.com' => 'mentawaisurfjourney@gmail.com',
            'admin@mentawaisurfescape.com' => 'mentawaisurfjourney@gmail.com',
        ];
        foreach ($contentTables as $table) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'id')) {
                continue;
            }
            foreach (DB::table($table)->get() as $record) {
                $changes = [];
                foreach (get_object_vars($record) as $column => $value) {
                    if ($column === 'id' || ! is_string($value) || $value === '') {
                        continue;
                    }
                    $updated = str_replace(array_keys($textReplacements), array_values($textReplacements), $value);
                    if ($updated !== $value) {
                        $changes[$column] = $updated;
                    }
                }
                if ($changes !== []) {
                    if (Schema::hasColumn($table, 'updated_at')) {
                        $changes['updated_at'] = $now;
                    }
                    DB::table($table)->where('id', $record->id)->update($changes);
                }
            }
        }

        // Rename the existing super-admin in place to preserve its authored articles and comments.
        if (Schema::hasTable('users')) {
            $oldEmail = 'admin@mentawaisurfescape.com'; // legacy address intentionally retained for migration lookup
            $newEmail = 'mentawaisurfjourney@gmail.com';
            $legacyAdmin = DB::table('users')->where('email', $oldEmail)->first();
            $currentAdmin = DB::table('users')->where('email', $newEmail)->first();
            $passwordHash = Hash::make('Admin@msj#!2026');

            if ($legacyAdmin && ! $currentAdmin) {
                DB::table('users')->where('id', $legacyAdmin->id)->update([
                    'name' => 'Mentawai Surf Journey Super Admin',
                    'email' => $newEmail,
                    'password' => $passwordHash,
                    'updated_at' => $now,
                ]);
            } elseif ($currentAdmin) {
                DB::table('users')->where('id', $currentAdmin->id)->update([
                    'name' => 'Mentawai Surf Journey Super Admin',
                    'password' => $passwordHash,
                    'updated_at' => $now,
                ]);

                // If both addresses already exist, preserve the former user's authored-content references
                // but retire its login and elevated roles rather than deleting the user row.
                if ($legacyAdmin && (int) $legacyAdmin->id !== (int) $currentAdmin->id) {
                    DB::table('users')->where('id', $legacyAdmin->id)->update([
                        'name' => 'Previous Super Admin',
                        'email' => 'previous-admin-'.$legacyAdmin->id.'@invalid.local',
                        'password' => Hash::make(bin2hex(random_bytes(32))),
                        'updated_at' => $now,
                    ]);

                    if (Schema::hasTable('model_has_roles')) {
                        DB::table('model_has_roles')
                            ->where('model_type', 'App\\Models\\User')
                            ->where('model_id', $legacyAdmin->id)
                            ->delete();
                    }
                    if (Schema::hasTable('model_has_permissions')) {
                        DB::table('model_has_permissions')
                            ->where('model_type', 'App\\Models\\User')
                            ->where('model_id', $legacyAdmin->id)
                            ->delete();
                    }
                }
            }
        }

        // Update the seeded room records with the confirmed accommodation facts supplied by the owner.
        if (Schema::hasTable('facilities')) {
            $bedroom = DB::table('facilities')->where('slug', 'bedroom-accommodation')->first();
            if ($bedroom) {
                $bedroomUpdate = [
                    'title' => 'Bedroom Accommodation',
                    'category' => 'Bedrooms',
                    'description' => 'The camp accommodates up to 8 guests across 2 bedrooms. Each bedroom has 4 beds and its own toilet inside the room. Please confirm room allocation for your dates with Bankvault Mentawai Surf Camp.',
                    'updated_at' => $now,
                ];
                if (Schema::hasColumn('facilities', 'guest_capacity')) $bedroomUpdate['guest_capacity'] = 8;
                if (Schema::hasColumn('facilities', 'room_size')) $bedroomUpdate['room_size'] = '2 bedrooms · 4 beds per room';
                if (Schema::hasColumn('facilities', 'highlights')) $bedroomUpdate['highlights'] = "2 bedrooms\n4 beds in each bedroom\nToilet inside each bedroom";
                DB::table('facilities')->where('id', $bedroom->id)->update($bedroomUpdate);
            }

            $bathroom = DB::table('facilities')->where('slug', 'bathroom-facilities')->first();
            if ($bathroom) {
                DB::table('facilities')->where('id', $bathroom->id)->update([
                    'description' => 'Each bedroom has a toilet inside the room. Confirm water availability, any additional bathroom facilities and current arrangements with Bankvault Mentawai Surf Camp before booking.',
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        // Do not revert branding, credentials or factual accommodation updates automatically.
    }
};
