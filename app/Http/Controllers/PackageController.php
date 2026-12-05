<?php

namespace App\Http\Controllers;

use App\Models\SurfPackage;

class PackageController extends Controller
{
    public function index()
    {
        return view('pages.packages', [
            'packages' => SurfPackage::published()->latest('updated_at')->get(),
            'seo' => ['title' => site_setting('packages_seo_title', 'Mentawai Surf Packages & Rates | Mentawai Surf Journey'), 'description' => site_setting('packages_seo_description', 'Compare Mentawai surf trip packages, inclusions and rates, then request availability for your preferred travel dates.'), 'image' => content_image(site_setting('packages_hero_image_url') ?: site_setting('seo_default_image_url'), asset('images/mentawai-surf-journey-logo.png')), 'schema' => ['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => site_setting('packages_seo_title', 'Mentawai Surf Packages & Rates | Mentawai Surf Journey'), 'url' => route('packages.index')]],
        ]);
    }
}
