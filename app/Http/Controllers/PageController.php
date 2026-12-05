<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about', ['seo' => ['title' => site_setting('about_seo_title', 'The Surfcamp | Mentawai Surf Journey'), 'description' => site_setting('about_seo_description', 'Discover the surf camp experience, accommodation planning and local hosting arrangements for your Mentawai surf trip.'), 'image' => content_image(site_setting('about_hero_image_url') ?: site_setting('seo_default_image_url'), asset('images/mentawai-surf-journey-logo.png')), 'schema' => ['@context' => 'https://schema.org', '@type' => 'AboutPage', 'name' => site_setting('about_seo_title', 'The Surfcamp | Mentawai Surf Journey'), 'url' => route('about')]]]);
    }

    public function terms()
    {
        return view('pages.terms', ['seo' => ['title' => site_setting('terms_seo_title', 'Terms of Use | Mentawai Surf Journey'), 'description' => site_setting('terms_seo_description', 'Terms for using Mentawai Surf Journey trip information and inquiry services.'), 'robots' => 'index,follow']]);
    }

    public function privacy()
    {
        return view('pages.privacy', ['seo' => ['title' => site_setting('privacy_seo_title', 'Privacy Policy | Mentawai Surf Journey'), 'description' => site_setting('privacy_seo_description', 'How Mentawai Surf Journey handles trip inquiry data and links to third-party services.'), 'robots' => 'index,follow']]);
    }
}
