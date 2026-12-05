<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\JournalPost;
use App\Models\SurfPackage;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('pages.home', [
            'destinations' => Destination::published()->latest('updated_at')->latest('id')->take(8)->get(),
            'packages' => SurfPackage::published()->latest('updated_at')->get(),
            'posts' => JournalPost::published()->with('author')->latest('updated_at')->take(3)->get(),
            'seo' => ['title' => site_setting('seo_default_title', 'Mentawai Surf Journey | Surf Trips in the Mentawai Islands'), 'description' => site_setting('seo_default_description', 'Plan your Mentawai Islands surf trip with curated packages and local hosting partners.'), 'image' => content_image(site_setting('hero_image_url') ?: site_setting('seo_default_image_url'), asset('images/mentawai-surf-journey-logo.png'))],
        ]);
    }
}
