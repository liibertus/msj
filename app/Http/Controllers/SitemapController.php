<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\JournalPost;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('about'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('packages.index'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('stay.index'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('getting-here'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('destinations.index'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('faq.index'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('gallery.index'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'weekly', 'priority' => '0.6'],
            ['loc' => route('journal.index'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('contact'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('terms'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'yearly', 'priority' => '0.2'],
            ['loc' => route('privacy'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'yearly', 'priority' => '0.2'],
        ]);

        Destination::published()->get(['slug', 'updated_at'])->each(function ($item) use ($urls) {
            $urls->push(['loc' => route('destinations.show', $item->slug), 'lastmod' => $item->updated_at?->toAtomString() ?? now()->toAtomString(), 'changefreq' => 'monthly', 'priority' => '0.7']);
        });
        JournalPost::published()->get(['slug', 'updated_at'])->each(function ($item) use ($urls) {
            $urls->push(['loc' => route('journal.show', $item->slug), 'lastmod' => $item->updated_at?->toAtomString() ?? now()->toAtomString(), 'changefreq' => 'monthly', 'priority' => '0.7']);
        });

        return response()->view('sitemap', ['urls' => $urls->unique('loc')->values()])->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
