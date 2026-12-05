<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\JournalPost;
use App\Models\SiteSetting;
use App\Models\SurfPackage;
use Illuminate\Database\Seeder;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'hero_eyebrow' => 'THE MENTAWAI ISLANDS · INDONESIA',
            'hero_title' => 'Find your next great wave.',
            'hero_subtitle' => 'Plan your surf trip with Mentawai Surf Journey. Local hosting and on-island services are provided by Bankvault Mentawai Surf Camp.',
            'hero_cta' => 'Explore surf packages',
            'hero_image_url' => '',
            'page_hero_image_url' => '',
            'about_hero_image_url' => '',
            'packages_hero_image_url' => '',
            'destinations_hero_image_url' => '',
            'journal_hero_image_url' => '',
            'getting_here_hero_image_url' => '',
            'facilities_hero_image_url' => '',
            'contact_hero_image_url' => '',
            'intro_eyebrow' => 'THE ESCAPE BEGINS HERE',
            'intro_title' => 'Not just a trip.\nYour own surf story.',
            'intro_body' => 'From the first swell forecast to the details of your stay, we help make planning your Mentawai surf trip feel more personal and less complicated.',
            'value_one' => 'Curated surf stays', 'value_two' => 'Local host coordination', 'value_three' => 'Clear trip enquiries',
            'destinations_eyebrow' => 'ISLANDS WORTH THE JOURNEY', 'destinations_title' => 'Discover Mentawai.',
            'packages_eyebrow' => 'FIND YOUR FIT', 'packages_title' => 'Stay for the surf.\nChoose your escape.',
            'packages_intro' => 'Choose a package to start your enquiry. Final inclusions, availability and arrangements are confirmed with the local host before payment.',
            'journal_eyebrow' => 'FIELD NOTES & ISLAND STORIES', 'journal_title' => 'The surf journal.',
            'cta_eyebrow' => 'YOUR NEXT CHAPTER IS OUT THERE', 'cta_title' => 'The ocean is calling.\nWill you answer?',
            'cta_body' => 'Tell us your dates, group size and the kind of surf trip you have in mind. We’ll help you take the next step.', 'cta_button' => 'Start planning',
            'about_image_url' => '',
            'about_hero_eyebrow' => 'THE SURFCAMP', 'about_hero_title' => 'Good surf starts\nwith good planning.', 'about_hero_body' => 'We connect the dream of a Mentawai surf trip with the practical details that make it possible.',
            'packages_hero_eyebrow' => 'SURF PACKAGES', 'packages_hero_title' => 'Stay close to\nwhat moves you.', 'packages_hero_body' => 'Compare the options, tell us your dates and receive a written quote with the services and arrangements confirmed by the local host.',
            'destinations_hero_eyebrow' => 'EXPLORE THE ARCHIPELAGO', 'destinations_hero_title' => 'Many islands.\nOne wild horizon.', 'destinations_hero_body' => 'Browse our destination notes and use them as a starting point for a conversation about your surf trip.',
            'journal_hero_eyebrow' => 'THE SURF JOURNAL', 'journal_hero_title' => 'Field notes from\nthe edge of the map.', 'journal_hero_body' => 'Travel advice, island stories and practical ideas for planning a surf trip to the Mentawai Islands.',
            'getting_here_hero_eyebrow' => 'THE ROUTE TO THE ISLANDS',
            'getting_here_hero_title' => 'Getting here,\nstep by step.',
            'getting_here_hero_body' => 'From your arrival in Padang to Bankvault Mentawai Surf Camp, use this guide as a starting point and confirm each travel detail for your dates.',
            'getting_here_intro' => 'The journey to the Mentawai Islands usually involves more than one leg. Follow these steps as a planning guide, then confirm current schedules, transfer points, tickets and pick-up arrangements with your booking contact before departure.',
            'getting_here_planning_note_title' => 'Confirm before you travel',
            'getting_here_planning_note_body' => 'Departure schedules, ports, transfer methods and travel times can change. Your written booking confirmation and the local host’s instructions for your travel dates take priority over general guidance on this page.',
            'getting_here_seo_title' => 'Getting to Bankvault Mentawai Surf Camp | Mentawai Surf Journey',
            'getting_here_seo_description' => 'Follow a practical step-by-step travel guide from Padang to Bankvault Mentawai Surf Camp in the Mentawai Islands.',
            'facilities_hero_eyebrow' => 'STAY, REST & RESET',
            'facilities_hero_title' => 'The details that\nmake the stay.',
            'facilities_hero_body' => 'Explore photos and details of facilities and amenities offered by Bankvault Mentawai Surf Camp. Availability is confirmed for your selected dates.',
            'facilities_intro' => 'Browse the facilities published by the host and check each description carefully. If an amenity matters to your trip, ask us to confirm its availability and any additional cost before booking.',
            'facilities_note_title' => 'A clear picture before you book',
            'facilities_note_body' => 'Facilities and services shown here are published after review. Room allocation, meals, boat transfers, Wi-Fi coverage and other amenities should be reconfirmed with Bankvault for your exact dates and package.',
            'facilities_seo_title' => 'Bankvault Mentawai Surf Camp Facilities & Amenities | Mentawai Surf Journey',
            'facilities_seo_description' => 'Explore photos and descriptions of surf camp rooms, dining, transfers and amenities. Confirm details with the local host before booking.',
            'contact_hero_eyebrow' => 'START A CONVERSATION', 'contact_hero_title' => 'Your surf story\nstarts with a hello.', 'contact_hero_body' => 'Share a few details about your trip and we’ll help you request the right information from the local host.',
            'about_section_eyebrow' => 'A SMALL TEAM, A BIG OCEAN',
            'about_title' => 'A more thoughtful way to plan your Mentawai surf trip.',
            'about_body' => 'Mentawai Surf Journey is the marketing and trip-planning brand working in partnership with Bankvault Mentawai Surf Camp. We help international surfers explore packages and plan their stay, while Bankvault provides the agreed local hosting and on-island services. Host details, package inclusions, availability and payment terms are confirmed transparently before booking.',
            'contact_email' => 'mentawaisurfjourney@gmail.com',
            'contact_whatsapp' => '6282315509025',
            'contact_phone_display' => '+62 823-1550-9025',
            'partner_name' => 'Bankvault Mentawai Surf Camp',
            'partner_description' => 'Local hosting partner for agreed accommodation, meals, transfers and surf-trip services. Specific inclusions are confirmed in each written booking offer.',
            'contact_location' => 'Mentawai Islands, West Sumatra, Indonesia',
            'google_maps_url' => 'https://maps.app.goo.gl/vKP71byBUVSLfhij8',
            'instagram_url' => '',
            'facebook_url' => '',
            'seo_default_title' => 'Mentawai Surf Journey | Surf Trips in the Mentawai Islands',
            'seo_default_description' => 'Plan your Mentawai Islands surf trip with surf packages, destination guides and local hosting arrangements.',
            'footer_note' => 'Local hosting and on-island services are provided by Bankvault Mentawai Surf Camp. Booking enquiries and trip planning are handled through Mentawai Surf Journey.',
        ];
        $preserveIfAlreadySet = ['google_maps_url'];
        $imageSettingKeys = ['hero_image_url', 'page_hero_image_url', 'about_image_url', 'about_hero_image_url', 'packages_hero_image_url', 'destinations_hero_image_url', 'journal_hero_image_url', 'getting_here_hero_image_url', 'facilities_hero_image_url', 'contact_hero_image_url'];
        foreach ($settings as $key => $value) {
            $existing = SiteSetting::query()->where('key', $key)->value('value');
            if (in_array($key, $preserveIfAlreadySet, true) && filled($existing)) {
                // Preserve the URL configured dynamically by the site administrator.
                continue;
            }
            if (in_array($key, $imageSettingKeys, true) && filled($existing) && ! preg_match('/^(https?:)?\/\//i', (string) $existing)) {
                // Preserve a local image already uploaded in Site Settings when the seeder is re-run.
                continue;
            }
            SiteSetting::query()->updateOrCreate(['key' => $key], ['value' => str_replace('\\n', "\n", (string) $value)]);
        }

        if (! SiteSetting::query()->where('key', 'social_links')->exists()) {
            $initialSocialLinks = [];
            foreach (['instagram_url', 'facebook_url'] as $legacySocialKey) {
                $legacyUrl = trim((string) SiteSetting::query()->where('key', $legacySocialKey)->value('value'));
                if (filter_var($legacyUrl, FILTER_VALIDATE_URL) && strtolower((string) parse_url($legacyUrl, PHP_URL_SCHEME)) === 'https') {
                    $platform = social_platform_from_url($legacyUrl);
                    $initialSocialLinks[] = ['url' => $legacyUrl, 'platform' => $platform, 'label' => social_platform_label($platform)];
                }
            }
            SiteSetting::putValue('social_links', $initialSocialLinks);
        }

        $destinations = [
            ['title' => 'Northern Mentawai', 'slug' => 'northern-mentawai', 'location' => 'Mentawai Islands, Indonesia', 'excerpt' => 'Explore the northern part of the Mentawai chain and plan a surf-focused island stay around your dates and ability.', 'description' => 'Northern Mentawai is part of the wider island chain known among surf travellers. Surf conditions and suitable breaks vary with swell, wind, tide and experience. Work with your local host to plan suitable sessions and confirm transport before your trip.', 'image_path' => null, 'seo_title' => 'Northern Mentawai Surf Travel Guide', 'seo_description' => 'Plan a surf trip to Northern Mentawai with local trip-planning support.', 'is_published' => true],
            ['title' => 'Central Mentawai', 'slug' => 'central-mentawai', 'location' => 'Mentawai Islands, Indonesia', 'excerpt' => 'Use local trip planning to match your itinerary, surf experience and preferred time on the islands.', 'description' => 'Central Mentawai offers a different base for exploring the island chain. Ask about travel time, boat arrangements, local conditions and the most suitable itinerary for your group before committing to a package.', 'image_path' => null, 'seo_title' => 'Central Mentawai Surf Travel Guide', 'seo_description' => 'Explore Central Mentawai trip options and practical planning information.', 'is_published' => true],
            ['title' => 'Southern Mentawai', 'slug' => 'southern-mentawai', 'location' => 'Mentawai Islands, Indonesia', 'excerpt' => 'Discover how to plan a surf escape around your available dates and the local host’s operating area.', 'description' => 'Southern Mentawai is another part of the archipelago that travellers may consider when building an itinerary. Availability, transfers and surf access should be checked with the local operator for the precise dates of travel.', 'image_path' => null, 'seo_title' => 'Southern Mentawai Surf Travel Guide', 'seo_description' => 'Plan a Southern Mentawai surf journey and confirm local logistics before travel.', 'is_published' => true],
        ];
        foreach ($destinations as $destination) {
            $record = Destination::query()->firstOrNew(['slug' => $destination['slug']]);
            unset($destination['image_path']);
            $record->fill($destination);
            if (! $record->exists || ! filled($record->image_path) || preg_match('/^(https?:)?\/\//i', (string) $record->image_path)) $record->image_path = null;
            $record->save();
        }

        $packages = [
            ['title' => 'Basic', 'slug' => 'basic', 'price_eur' => 55, 'duration_label' => 'per person / night', 'badge' => 'Flexible stay', 'description' => 'A straightforward option for surfers who want to discuss their dates and stay requirements with a local host. Exact inclusions, transfer arrangements and availability are confirmed in your quotation before payment.', 'features' => ['€55 per person, per night', 'Availability confirmed before booking', 'Written list of included services provided with the quote'], 'image_path' => null, 'seo_title' => 'Basic Mentawai Surf Package | Mentawai Surf Journey', 'seo_description' => 'Explore the Basic Mentawai surf package at €55 per person per night. Confirm inclusions and availability with the local host.', 'is_published' => true],
            ['title' => 'All-Inclusive', 'slug' => 'all-inclusive', 'price_eur' => 120, 'duration_label' => 'per person / night', 'badge' => 'Full-trip option', 'description' => 'A more comprehensive package option for travellers who prefer to coordinate their stay through one trip enquiry. The precise services included are confirmed by the local host in your quotation before payment.', 'features' => ['€120 per person, per night', 'Package details confirmed before booking', 'Local host coordination for agreed services'], 'image_path' => null, 'seo_title' => 'All-Inclusive Mentawai Surf Package | Mentawai Surf Journey', 'seo_description' => 'Explore the All-Inclusive Mentawai surf package at €120 per person per night. Confirm inclusions and availability with the local host.', 'is_published' => true],
        ];
        foreach ($packages as $package) {
            $record = SurfPackage::query()->firstOrNew(['slug' => $package['slug']]);
            unset($package['image_path']);
            $record->fill($package);
            if (! $record->exists || ! filled($record->image_path) || preg_match('/^(https?:)?\/\//i', (string) $record->image_path)) $record->image_path = null;
            $record->save();
        }

        $posts = [
            ['title' => 'Planning a Mentawai Surf Trip: What to Confirm Before You Go', 'slug' => 'planning-a-mentawai-surf-trip', 'excerpt' => 'A practical checklist to help you organise dates, transfers, package details and expectations before travelling to the islands.', 'body' => "A surf trip to the Mentawai Islands takes a little more preparation than a quick beach escape. Start by checking your travel dates with the local host and make sure the accommodation and transfer arrangements are confirmed before purchasing non-refundable tickets.\n\nAsk for a written package breakdown. Confirm what is included, which meals or transfers are covered, what extra costs may apply, and how the operator handles changes caused by weather or transport schedules.\n\nShare your group's surf experience, preferred trip pace and any special needs in advance. Conditions change, so the local operator's guidance for your exact dates should take priority over general online advice.\n\nBefore paying, make sure you understand the payment schedule, cancellation terms, emergency contact process and the identity of the host delivering your stay.", 'image_path' => null, 'seo_title' => 'Planning a Mentawai Surf Trip: Essential Checklist', 'seo_description' => 'Check travel dates, transfers, package inclusions and cancellation terms before your Mentawai surf trip.', 'published_at' => now()->subDays(2), 'is_published' => true],
            ['title' => 'What to Pack for a Tropical Surf Escape', 'slug' => 'what-to-pack-for-a-tropical-surf-escape', 'excerpt' => 'Prepare for a remote island surf trip with a practical list of surf essentials and travel documents.', 'body' => "Packing well keeps a remote surf trip simpler. Start with your preferred boards or confirm board availability with your host. Bring leashes, reef-safe sun protection where available, rash guards, repair essentials and any personal surf equipment you rely on.\n\nKeep travel documents, booking confirmations, insurance information and essential medication in a secure dry bag. Ask your host about laundry, power availability, luggage limits and which items are easy or difficult to buy locally.\n\nThe right packing list depends on your travel dates, itinerary and the facilities available at your accommodation. Confirm the practical details with your host before departure.", 'image_path' => null, 'seo_title' => 'What to Pack for a Mentawai Surf Trip', 'seo_description' => 'A practical packing checklist for your tropical Mentawai surf journey.', 'published_at' => now()->subDay(), 'is_published' => true],
            ['title' => 'Choosing the Right Mentawai Surf Package', 'slug' => 'choosing-the-right-mentawai-surf-package', 'excerpt' => 'Compare package price, inclusions, duration and travel support before deciding which option fits your trip.', 'body' => "The lowest headline price is not always the best fit for every traveller. Compare what each package actually includes and make sure prices use the same basis, such as per person per night.\n\nFor Mentawai Surf Journey, the Basic and All-Inclusive options are priced per person per night. Request a written quotation that confirms your dates, group size, included meals, transfers, surf logistics and any additional charges.\n\nIf you are travelling as a group, ask whether the itinerary can accommodate different surf abilities and what happens if weather or transport affects the plan. A clear quote helps you compare options fairly and avoid surprises later.", 'image_path' => null, 'seo_title' => 'How to Choose a Mentawai Surf Package', 'seo_description' => 'Compare Mentawai surf packages by inclusions, group needs and nightly pricing.', 'published_at' => now(), 'is_published' => true],
        ];
        foreach ($posts as $post) {
            $record = JournalPost::query()->firstOrNew(['slug' => $post['slug']]);
            unset($post['image_path']);
            $record->fill($post);
            if (! $record->user_id) {
                $record->user_id = \App\Models\User::query()->where('email', 'mentawaisurfjourney@gmail.com')->value('id');
            }
            if (! $record->exists || ! filled($record->image_path) || preg_match('/^(https?:)?\/\//i', (string) $record->image_path)) $record->image_path = null;
            $record->save();
        }
    }
}
