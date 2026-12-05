<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Faq;
use App\Models\GettingHereStep;
use App\Models\SurfPackage;
use App\Models\User;
use Illuminate\Database\Seeder;

class GettingHereContentSeeder extends Seeder
{
    public function run(): void
    {
        // The standard local-install workflow runs this named seeder directly.
        // On a fresh database only, bootstrap permissions/admin and starter site content.
        $initialAdmin = User::query()->where('email', 'mentawaisurfjourney@gmail.com')->first();
        if (! $initialAdmin || ! $initialAdmin->hasRole('super-admin')) {
            $this->call(RolePermissionSeeder::class);
        }
        if (! SurfPackage::query()->exists()) {
            $this->call(DemoContentSeeder::class);
        }
        $steps = [
            [
                'step_number' => 1, 'title' => 'Fly to Padang', 'slug' => 'fly-to-padang',
                'stage_label' => 'INTERNATIONAL ARRIVAL', 'location' => 'Minangkabau International Airport (PDG)',
                'description' => 'Padang in West Sumatra is your gateway to the Mentawai Islands. Plan to arrive at least one day before your confirmed onward departure, allowing time for an overnight stay and any schedule changes.',
                'travel_tip' => 'Share your flight arrival time with Mentawai Surf Journey and confirm the next day’s departure time, meeting point and ticket arrangements in writing.',
                'image_path' => 'content/getting-here/step-01.svg', 'is_published' => true,
            ],
            [
                'step_number' => 2, 'title' => 'Stay overnight in Padang', 'slug' => 'stay-overnight-in-padang',
                'stage_label' => 'REST & PREPARE', 'location' => 'Padang, West Sumatra',
                'description' => 'An overnight stay gives you a buffer between your international flight and the onward journey. Keep your travel documents and booking details close, and leave room for changes to transport timing.',
                'travel_tip' => 'Confirm where you need to check in and how early you should arrive for your onward service. Your actual departure instructions take priority over general guidance.',
                'image_path' => 'content/getting-here/step-02.svg', 'is_published' => true,
            ],
            [
                'step_number' => 3, 'title' => 'Confirm your sea transfer', 'slug' => 'confirm-sea-transfer',
                'stage_label' => 'TRAVEL CHECKLIST', 'location' => 'Departure port confirmed for your booking',
                'description' => 'The service, departure point, ticketing process, luggage allowance and travel time depend on the confirmed route and dates. Make sure you have the latest details before leaving your accommodation.',
                'travel_tip' => 'Ask your booking contact to confirm the operator, departure port, check-in time, ticket status and the person to contact if your flight or arrival is delayed.',
                'image_path' => 'content/getting-here/step-03.svg', 'is_published' => true,
            ],
            [
                'step_number' => 4, 'title' => 'Travel to the Mentawai Islands', 'slug' => 'travel-to-the-mentawai-islands',
                'stage_label' => 'ISLAND TRANSFER', 'location' => 'Follow your confirmed ticket and operator instructions',
                'description' => 'Board the inter-island service specified in your confirmed itinerary. Keep identification, ticket or booking confirmation, essential medication and a small set of valuables within easy reach during the journey.',
                'travel_tip' => 'Do not rely on an old online timetable. Verify the current departure and arrival details for your own travel date with the operator or local host.',
                'image_path' => 'content/getting-here/step-04.svg', 'is_published' => true,
            ],
            [
                'step_number' => 5, 'title' => 'Meet your local host for the final transfer', 'slug' => 'meet-your-host-for-final-transfer',
                'stage_label' => 'LOCAL CONNECTION', 'location' => 'Meeting point confirmed by Bankvault',
                'description' => 'The final connection to the camp is coordinated according to the agreed itinerary. Bankvault Mentawai Surf Camp should confirm the pick-up point, meeting contact, transfer method and expected arrival window before you travel.',
                'travel_tip' => 'Save the local host’s contact details offline and reconfirm the plan when your inter-island arrival time is known.',
                'image_path' => 'content/getting-here/step-05.svg', 'is_published' => true,
            ],
            [
                'step_number' => 6, 'title' => 'Arrive at Bankvault Mentawai Surf Camp', 'slug' => 'arrive-at-bankvault-mentawai-surf-camp',
                'stage_label' => 'WELCOME TO CAMP', 'location' => 'Bankvault Mentawai Surf Camp',
                'description' => 'When you arrive, check in with the host team and review the arrangements confirmed in your written offer. Ask about room allocation, meals, surf planning, boat arrangements and any services that depend on weather or local conditions.',
                'travel_tip' => 'Keep your written booking offer accessible so you and the host can quickly check the agreed package inclusions, payment terms and any outstanding details.',
                'image_path' => 'content/getting-here/step-06.svg', 'is_published' => true,
            ],
        ];

        foreach ($steps as $step) {
            $existingStep = GettingHereStep::withTrashed()->where('slug', $step['slug'])->first();
            if ($existingStep) {
                // Respect an administrator's archive decision when rerunning this seeder.
                continue;
            }
            GettingHereStep::create($step);
        }

        $facilityExamples = [
            [
                'title' => 'Bedroom & Accommodation', 'slug' => 'bedroom-accommodation', 'category' => 'Bedrooms',
                'description' => 'The camp accommodates up to 8 guests across 2 bedrooms. Each bedroom has 4 beds and its own toilet inside the room. Please confirm room allocation for your dates with Bankvault Mentawai Surf Camp.',
                'guest_capacity' => 8, 'room_size' => '2 bedrooms · 4 beds per room', 'highlights' => "2 bedrooms\n4 beds in each bedroom\nToilet inside each bedroom",
                'availability_status' => 'confirm_with_host', 'image_path' => 'facilities/demo-bedroom.svg',
            ],
            [
                'title' => 'Bathroom Facilities', 'slug' => 'bathroom-facilities', 'category' => 'Bathrooms',
                'description' => 'Each bedroom has a toilet inside the room. Confirm water availability, any additional bathroom facilities and current arrangements with Bankvault Mentawai Surf Camp before booking.',
                'availability_status' => 'confirm_with_host', 'image_path' => 'facilities/demo-bathroom.svg',
            ],
            [
                'title' => 'Food & Dining', 'slug' => 'food-and-dining', 'category' => 'Food & Dining',
                'description' => 'Meal options, dietary requests and included dining arrangements can vary by package. Share any dietary needs in your enquiry so the current menu, meal schedule and inclusions can be confirmed with the host.',
                'availability_status' => 'confirm_with_host', 'image_path' => 'facilities/demo-food.svg',
            ],
            [
                'title' => 'Transfers & Boat Access', 'slug' => 'speedboat-and-transfers', 'category' => 'Transfers & Boats',
                'description' => 'Transfer routes and boat arrangements depend on the itinerary and selected package. Departure points, luggage limits, costs and timing are confirmed in your written travel plan before you set off.',
                'availability_status' => 'confirm_with_host', 'image_path' => 'facilities/demo-speedboat.svg',
            ],
            [
                'title' => 'Connectivity & Wi-Fi', 'slug' => 'wifi-and-connectivity', 'category' => 'Connectivity',
                'description' => 'Connectivity can vary across the islands and at camp. Tell us if reliable internet or mobile reception is important so we can confirm the current options and any limitations before booking.',
                'availability_status' => 'confirm_with_host', 'image_path' => 'facilities/demo-wifi.svg',
            ],
            [
                'title' => 'Surf Services & Equipment', 'slug' => 'surfing-and-equipment', 'category' => 'Surf Facilities',
                'description' => 'Surf services, guiding, equipment and boat sessions depend on your package, conditions and the operating schedule. Included services, safety arrangements and any additional charges are confirmed in writing before booking.',
                'availability_status' => 'confirm_with_host', 'image_path' => 'facilities/demo-surfing.svg',
            ],
            [
                'title' => 'Shared & Outdoor Spaces', 'slug' => 'shared-and-outdoor-areas', 'category' => 'Shared Spaces',
                'description' => 'Explore the shared and outdoor spaces listed for the camp. Exact facilities, guest access and any usage arrangements are confirmed with the host for your travel dates; current approved photos can be uploaded through the CMS.',
                'availability_status' => 'confirm_with_host', 'image_path' => 'facilities/demo-common.svg',
            ],
        ];

        foreach ($facilityExamples as $facility) {
            // Do not try to recreate a unique slug that already exists in the soft-deleted archive.
            $archived = Facility::onlyTrashed()->where('slug', $facility['slug'])->exists();
            if ($archived) {
                continue;
            }

            $record = Facility::query()->firstOrNew(['slug' => $facility['slug']]);

            if (! $record->exists) {
                $record->fill($facility + ['is_featured' => false, 'is_published' => true])->save();
                continue;
            }

            // Refresh only known placeholder copy from the previous demo seed; preserve any editor-written content.
            $legacyPlaceholderPrefixes = [
                'Add confirmed room types', 'Describe the bathroom setup', 'Add current dining photos',
                'Describe the boat and transfer', 'Confirm coverage, availability', 'Add only confirmed information',
                'Upload current photos and describe', 'SAMPLE CONTENT',
            ];
            foreach ($legacyPlaceholderPrefixes as $prefix) {
                if (str_starts_with((string) $record->description, $prefix)) {
                    $record->description = $facility['description'];
                    break;
                }
            }

            // A local demo illustration fills only an empty image field; real uploads are never overwritten.
            if (! filled($record->image_path)) $record->image_path = $facility['image_path'];
            $record->is_published = true;
            $record->save();
        }

        $faqExamples = [
            ['title' => 'When should I arrive in Padang?', 'slug' => 'when-to-arrive-in-padang', 'body' => 'The general planning guidance is to arrive in Padang at least one day before your confirmed onward departure to the Mentawai Islands. Always reconfirm the latest departure time, check-in point and travel arrangements for your own dates with your booking contact.'],
            ['title' => 'Are package prices per person or per trip?', 'slug' => 'package-price-basis', 'body' => 'The published Basic and All-Inclusive prices are per person per night. Final inclusions, availability, transfer arrangements and total trip costs are confirmed in a written offer before payment.'],
            ['title' => 'What is included in my selected package?', 'slug' => 'package-inclusions', 'body' => 'Package inclusions can differ. We will confirm the exact accommodation, meals, transfers, surf-related services, additional costs and payment terms with Bankvault Mentawai Surf Camp in the written booking offer.'],
            ['title' => 'Can you confirm room capacity for our group?', 'slug' => 'room-capacity-for-groups', 'body' => 'Yes. Share your group size and travel dates in the trip enquiry. We will ask the local host to confirm which rooms are available and the maximum capacity for your specific dates before your booking is finalised.'],
            ['title' => 'Is Wi-Fi available at the camp?', 'slug' => 'wifi-availability', 'body' => 'Connectivity can vary by location and current setup. Please ask us to confirm Wi-Fi availability, coverage areas and any limitations with Bankvault Mentawai Surf Camp for your stay.'],
            ['title' => 'How do I confirm a booking?', 'slug' => 'how-to-confirm-a-booking', 'body' => 'Send your preferred dates, guest count, package interest and relevant questions through the trip enquiry form. We will confirm availability and the written offer, including payment and cancellation terms, before you make a booking payment.'],
        ];
        foreach ($faqExamples as $faqData) {
            if (Faq::withTrashed()->where('slug', $faqData['slug'])->exists()) continue;
            Faq::create($faqData + ['is_published' => true]);
        }

    }
}
