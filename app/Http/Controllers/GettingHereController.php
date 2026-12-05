<?php

namespace App\Http\Controllers;

use App\Models\GettingHereStep;

class GettingHereController extends Controller
{
    public function __invoke()
    {
        $steps = GettingHereStep::published()
            ->orderBy('step_number')
            ->orderBy('updated_at')
            ->orderBy('id')
            ->get();

        return view('pages.getting-here', [
            'steps' => $steps,
            'seo' => [
                'title' => site_setting('getting_here_seo_title', 'Getting to Bankvault Mentawai Surf Camp | Mentawai Surf Journey'),
                'description' => site_setting('getting_here_seo_description', 'A step-by-step guide to travelling from your international arrival in Padang to Bankvault Mentawai Surf Camp.'),
                'image' => content_image(site_setting('getting_here_hero_image_url') ?: site_setting('seo_default_image_url'), asset('images/mentawai-surf-journey-logo.png')),
                'schema' => [
                    '@context' => 'https://schema.org',
                    '@type' => 'TravelAction',
                    'name' => 'Travel to Bankvault Mentawai Surf Camp',
                    'description' => site_setting('getting_here_hero_body', 'Follow the steps and confirm travel arrangements with your local host.'),
                    'url' => route('getting-here'),
                ],
            ],
        ]);
    }
}
