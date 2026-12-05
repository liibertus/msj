<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $imagesQuery = GalleryItem::published()->where('media_type', 'image')->orderByDesc('updated_at')->orderByDesc('id');
        $videosQuery = GalleryItem::published()->where('media_type', 'video')->whereNotNull('video_path')->orderByDesc('updated_at')->orderByDesc('id');
        $imageTotal = (clone $imagesQuery)->count();
        $videoTotal = (clone $videosQuery)->count();
        $images = (clone $imagesQuery)->take(6)->get();
        $videos = (clone $videosQuery)->take(6)->get();

        return view('pages.gallery', [
            'images' => $images,
            'videos' => $videos,
            'imageTotal' => $imageTotal,
            'videoTotal' => $videoTotal,
            'hasMoreImages' => $imageTotal > $images->count(),
            'hasMoreVideos' => $videoTotal > $videos->count(),
            'seo' => [
                'title' => site_setting('gallery_seo_title', 'Mentawai Surf Journey Photo & Video Gallery'),
                'description' => site_setting('gallery_seo_description', 'Explore visual moments from Mentawai Surf Journey and its local hosting partner.'),
                'image' => content_image(site_setting('gallery_hero_image_url') ?: site_setting('seo_default_image_url'), asset('images/mentawai-surf-journey-logo.png')),
                'schema' => ['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => 'Mentawai Surf Journey Gallery', 'url' => route('gallery.index')],
            ],
        ]);
    }

    public function loadMore(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:images,videos'],
            'offset' => ['required', 'integer', 'min:6', 'max:100000'],
        ]);
        $mediaType = $data['type'] === 'videos' ? 'video' : 'image';
        $query = GalleryItem::published()->where('media_type', $mediaType)->orderByDesc('updated_at')->orderByDesc('id');
        if ($mediaType === 'video') $query->whereNotNull('video_path');
        $total = (clone $query)->count();
        $offset = (int) $data['offset'];
        $items = (clone $query)->skip($offset)->take(6)->get();
        $html = view('pages.gallery-partials.items', ['items' => $items, 'mediaType' => $mediaType, 'startIndex' => $offset])->render();

        return response()->json([
            'html' => $html,
            'nextOffset' => $offset + $items->count(),
            'total' => $total,
            'hasMore' => ($offset + $items->count()) < $total,
        ])->header('Cache-Control', 'no-store');
    }
}
