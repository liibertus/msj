<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index()
    {
        $query = Destination::published()->latest('updated_at')->latest('id');
        $totalDestinations = (clone $query)->count();
        $destinations = (clone $query)->take(6)->get();

        return view('destinations.index', [
            'destinations' => $destinations,
            'totalDestinations' => $totalDestinations,
            'hasMoreDestinations' => $totalDestinations > $destinations->count(),
            'seo' => [
                'title' => site_setting('destinations_seo_title', 'Mentawai Islands Surf Destinations | Mentawai Surf Journey'),
                'description' => site_setting('destinations_seo_description', 'Explore surf destinations and travel inspiration for a trip to the Mentawai Islands, Indonesia.'),
                'image' => content_image(site_setting('destinations_hero_image_url') ?: site_setting('seo_default_image_url'), asset('images/mentawai-surf-journey-logo.png')),
            ],
        ]);
    }

    public function loadMore(Request $request)
    {
        $validated = $request->validate([
            'offset' => ['required', 'integer', 'min:6', 'max:100000'],
        ]);

        $offset = (int) $validated['offset'];
        $query = Destination::published()->latest('updated_at')->latest('id');
        $total = (clone $query)->count();
        $destinations = (clone $query)->skip($offset)->take(3)->get();

        $html = view('destinations.partials.cards', [
            'destinations' => $destinations,
            'startIndex' => $offset,
        ])->render();

        return response()->json([
            'html' => $html,
            'nextOffset' => $offset + $destinations->count(),
            'total' => $total,
            'hasMore' => ($offset + $destinations->count()) < $total,
        ])->header('Cache-Control', 'no-store');
    }

    public function show(string $slug)
    {
        $destination = Destination::published()->where('slug', $slug)->firstOrFail();
        return view('destinations.show', ['destination' => $destination, 'seo' => [
            'title' => $destination->seo_title ?: $destination->title.' | Mentawai Surf Journey',
            'description' => $destination->seo_description ?: $destination->excerpt ?: 'Explore '.$destination->title.' in the Mentawai Islands.',
            'image' => content_image($destination->image_path),
            'schema' => ['@context' => 'https://schema.org', '@type' => 'TouristDestination', 'name' => $destination->title, 'description' => $destination->seo_description ?: $destination->excerpt, 'url' => route('destinations.show', $destination->slug), 'image' => content_image($destination->image_path), 'containedInPlace' => ['@type' => 'Place', 'name' => 'Mentawai Islands, Indonesia']],
        ]]);
    }
}
