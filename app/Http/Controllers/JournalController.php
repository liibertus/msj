<?php

namespace App\Http\Controllers;

use App\Models\JournalPost;

class JournalController extends Controller
{
    public function index()
    {
        return view('journal.index', ['posts' => JournalPost::published()->with('author')->withCount(['likes', 'approvedComments'])->latest('updated_at')->paginate(9), 'seo' => ['title' => site_setting('journal_seo_title', 'Surf Journal & Mentawai Travel Guides | Mentawai Surf Journey'), 'description' => site_setting('journal_seo_description', 'Read surf travel tips, Mentawai destination guides, trip planning advice and island stories.'), 'image' => content_image(site_setting('journal_hero_image_url') ?: site_setting('seo_default_image_url'), asset('images/mentawai-surf-journey-logo.png'))]]);
    }

    public function show(string $slug)
    {
        $post = JournalPost::published()->with(['author'])->withCount(['likes', 'approvedComments'])->where('slug', $slug)->firstOrFail();
        JournalPost::query()->whereKey($post->getKey())->increment('views_count');
        $post->views_count = (int) $post->views_count + 1;
        $comments = $post->approvedComments()
            ->whereNull('parent_id')
            ->reorder()
            ->with(['user', 'replies.user', 'replies.replies.user', 'replies.replies.replies.user', 'replies.replies.replies.replies.user'])
            ->oldest()
            ->get();
        return view('journal.show', ['post' => $post, 'comments' => $comments, 'seo' => [
            'title' => $post->seo_title ?: $post->title.' | Mentawai Surf Journey Journal',
            'description' => $post->seo_description ?: $post->excerpt,
            'type' => 'article', 'image' => content_image($post->image_path),
            'schema' => ['@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $post->title, 'description' => $post->seo_description ?: $post->excerpt, 'image' => content_image($post->image_path), 'datePublished' => optional($post->published_at)->toAtomString(), 'dateModified' => $post->updated_at->toAtomString(), 'mainEntityOfPage' => route('journal.show', $post->slug), 'author' => ['@type' => $post->author ? 'Person' : 'Organization', 'name' => $post->author?->name ?: 'Mentawai Surf Journey']],
        ]]);
    }
}
