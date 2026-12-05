<?php

namespace App\Http\Controllers;

use App\Models\Facility;

class FacilityController extends Controller
{
    public function index()
    {
        $stayItems = Facility::published()
            ->where(fn ($query) => $query->whereNull('availability_status')->orWhere('availability_status', '!=', 'not_available'))
            ->latest('updated_at')->latest('id')->get();
        $categories = $stayItems->pluck('category')->filter()->unique()->values();
        $capacityLabel = trim((string) site_setting('stay_max_guest_capacity', '8'));
        $computedCapacity = $stayItems->whereIn('category', ['Bedrooms', 'Bedroom', 'Accommodation', 'Rooms'])->sum(fn (Facility $item) => (int) ($item->guest_capacity ?? 0));
        if ($computedCapacity > 0 && in_array(strtolower($capacityLabel), ['', 'confirm with local host', 'to be confirmed'], true)) $capacityLabel = (string) $computedCapacity;
        if ($capacityLabel === '') $capacityLabel = '8';

        return view('stay.index', [
            'stayItems' => $stayItems,
            'categories' => $categories,
            'capacityLabel' => $capacityLabel,
            'seo' => [
                'title' => site_setting('stay_seo_title', 'Stay & Accommodation in Mentawai | Mentawai Surf Journey'),
                'description' => site_setting('stay_seo_description', 'Explore accommodation details, room capacities and shared spaces at Bankvault Mentawai Surf Camp before planning your Mentawai surf trip.'),
                'image' => content_image(site_setting('stay_hero_image_url') ?: site_setting('seo_default_image_url'), asset('images/mentawai-surf-journey-logo.png')),
                'schema' => [
                    '@context' => 'https://schema.org',
                    '@type' => 'LodgingBusiness',
                    'name' => site_setting('partner_name', 'Bankvault Mentawai Surf Camp'),
                    'description' => site_setting('stay_hero_body', 'Accommodation details for a Mentawai surf trip.'),
                    'url' => route('stay.index'),
                    'containedInPlace' => ['@type' => 'Place', 'name' => 'Mentawai Islands, Indonesia'],
                ],
            ],
        ]);
    }
}
