<?php

namespace App\Http\Controllers;

use App\Models\Faq;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::published()->orderByDesc('updated_at')->orderByDesc('id')->get();

        return view('pages.faq', [
            'faqs' => $faqs,
            'seo' => [
                'title' => site_setting('faq_seo_title', 'Mentawai Surf Trip FAQs | Mentawai Surf Journey'),
                'description' => site_setting('faq_seo_description', 'Answers to common questions about Mentawai surf packages, accommodation, travel and booking.'),
                'image' => content_image(site_setting('faq_hero_image_url') ?: site_setting('seo_default_image_url'), asset('images/mentawai-surf-journey-logo.png')),
                'schema' => [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => $faqs->map(fn (Faq $faq) => [
                        '@type' => 'Question',
                        'name' => \Illuminate\Support\Str::title(mb_strtolower($faq->title)),
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($faq->body)],
                    ])->values()->all(),
                    'url' => route('faq.index'),
                ],
            ],
        ]);
    }
}
