<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    private array $fields = [
        // Homepage
        'hero_eyebrow' => ['Hero eyebrow', 'text'],
        'hero_title' => ['Hero headline', 'text'],
        'hero_subtitle' => ['Hero description', 'textarea'],
        'hero_cta' => ['Hero button label', 'text'],
        'hero_image_url' => ['Homepage hero image upload', 'image'],
        'intro_eyebrow' => ['Intro eyebrow', 'text'],
        'intro_title' => ['Intro heading', 'textarea'],
        'intro_body' => ['Intro text', 'textarea'],
        'value_one' => ['Value point 1', 'text'],
        'value_two' => ['Value point 2', 'text'],
        'value_three' => ['Value point 3', 'text'],
        'destinations_eyebrow' => ['Destinations section eyebrow', 'text'],
        'destinations_title' => ['Destinations section heading', 'text'],
        'packages_eyebrow' => ['Packages section eyebrow', 'text'],
        'packages_title' => ['Packages section heading', 'textarea'],
        'packages_intro' => ['Packages section introduction', 'textarea'],
        'journal_eyebrow' => ['Journal section eyebrow', 'text'],
        'journal_title' => ['Journal section heading', 'text'],
        'cta_eyebrow' => ['Closing CTA eyebrow', 'text'],
        'cta_title' => ['Closing CTA heading', 'textarea'],
        'cta_body' => ['Closing CTA description', 'textarea'],
        'cta_button' => ['Closing CTA button label', 'text'],

        // Dedicated page hero content and locally uploaded hero images.
        'about_hero_eyebrow' => ['The Surfcamp page hero eyebrow', 'text'],
        'about_hero_title' => ['The Surfcamp page hero heading', 'textarea'],
        'about_hero_body' => ['The Surfcamp page hero description', 'textarea'],
        'about_hero_image_url' => ['The Surfcamp page hero image upload', 'image'],
        'about_section_eyebrow' => ['The Surfcamp section eyebrow', 'text'],
        'about_title' => ['The Surfcamp section headline', 'text'],
        'about_body' => ['The Surfcamp section text', 'textarea'],
        'about_image_url' => ['The Surfcamp section image upload', 'image'],
        'about_seo_title' => ['The Surfcamp SEO title', 'text'],
        'about_seo_description' => ['The Surfcamp SEO description', 'textarea'],

        'packages_hero_eyebrow' => ['Packages page hero eyebrow', 'text'],
        'packages_hero_title' => ['Packages page hero heading', 'textarea'],
        'packages_hero_body' => ['Packages page hero description', 'textarea'],
        'packages_hero_image_url' => ['Packages page hero image upload', 'image'],
        'packages_seo_title' => ['Surf Packages & Rates SEO title', 'text'],
        'packages_seo_description' => ['Surf Packages & Rates SEO description', 'textarea'],

        'destinations_hero_eyebrow' => ['Destinations page hero eyebrow', 'text'],
        'destinations_hero_title' => ['Destinations page hero heading', 'textarea'],
        'destinations_hero_body' => ['Destinations page hero description', 'textarea'],
        'destinations_hero_image_url' => ['Destinations page hero image upload', 'image'],
        'destinations_seo_title' => ['Destinations SEO title', 'text'],
        'destinations_seo_description' => ['Destinations SEO description', 'textarea'],

        'journal_hero_eyebrow' => ['Journal page hero eyebrow', 'text'],
        'journal_hero_title' => ['Journal page hero heading', 'textarea'],
        'journal_hero_body' => ['Journal page hero description', 'textarea'],
        'journal_hero_image_url' => ['Journal page hero image upload', 'image'],
        'journal_seo_title' => ['Surf Journal SEO title', 'text'],
        'journal_seo_description' => ['Surf Journal SEO description', 'textarea'],

        // New journey and facilities pages.
        'getting_here_hero_eyebrow' => ['Getting Here page hero eyebrow', 'text'],
        'getting_here_hero_title' => ['Getting Here page hero heading', 'textarea'],
        'getting_here_hero_body' => ['Getting Here page hero description', 'textarea'],
        'getting_here_hero_image_url' => ['Getting Here page hero image upload', 'image'],
        'getting_here_intro' => ['Getting Here introduction', 'textarea'],
        'getting_here_planning_note_title' => ['Getting Here planning note title', 'text'],
        'getting_here_planning_note_body' => ['Getting Here planning note', 'textarea'],
        'getting_here_seo_title' => ['Getting Here SEO title', 'text'],
        'getting_here_seo_description' => ['Getting Here SEO description', 'textarea'],

        // Stay / accommodation page
        'stay_hero_eyebrow' => ['Stay page hero eyebrow', 'text'],
        'stay_hero_title' => ['Stay page hero heading', 'textarea'],
        'stay_hero_body' => ['Stay page hero description', 'textarea'],
        'stay_hero_image_url' => ['Stay page hero image upload', 'image'],
        'stay_intro' => ['Stay introduction', 'textarea'],
        'stay_intro_eyebrow' => ['Stay introduction eyebrow', 'text'],
        'stay_intro_title' => ['Stay introduction heading', 'textarea'],
        'stay_host_label' => ['Stay host label', 'text'],
        'stay_capacity_eyebrow' => ['Capacity section eyebrow', 'text'],
        'stay_capacity_metric_label' => ['Capacity metric label', 'text'],
        'stay_room_summary' => ['Bedroom summary', 'textarea'],
        'stay_bedroom_unit_label' => ['Bedroom unit label', 'text'],
        'stay_beds_per_room_label' => ['Beds-per-room label', 'text'],
        'stay_beds_summary' => ['Total beds summary', 'textarea'],
        'stay_ensuite_title' => ['Ensuite detail heading', 'text'],
        'stay_detail_eyebrow' => ['Accommodation details eyebrow', 'text'],
        'stay_detail_title' => ['Accommodation details heading', 'textarea'],
        'stay_detail_body' => ['Accommodation details introduction', 'textarea'],
        'stay_card_capacity_label' => ['Stay card capacity label', 'text'],
        'stay_card_room_label' => ['Stay card room label', 'text'],
        'stay_parallax_eyebrow' => ['Stay closing section eyebrow', 'text'],
        'stay_capacity_title' => ['Capacity section heading', 'text'],
        'stay_capacity_body' => ['Capacity section description', 'textarea'],
        'stay_max_guest_capacity' => ['Maximum guest capacity', 'number'],
        'stay_bedroom_count' => ['Number of bedrooms', 'number'],
        'stay_beds_per_room' => ['Beds in each bedroom', 'number'],
        'stay_ensuite_toilet' => ['Ensuite toilet arrangement', 'text'],
        'stay_parallax_title' => ['Parallax section heading', 'textarea'],
        'stay_parallax_body' => ['Parallax section description', 'textarea'],
        'stay_parallax_image_url' => ['Parallax background image upload', 'image'],
        'stay_note_title' => ['Stay closing note heading', 'text'],
        'stay_note_body' => ['Stay closing note', 'textarea'],
        'stay_seo_title' => ['Stay SEO title', 'text'],
        'stay_seo_description' => ['Stay SEO description', 'textarea'],

        // FAQ page
        'faq_hero_eyebrow' => ['FAQ page hero eyebrow', 'text'],
        'faq_hero_title' => ['FAQ page hero heading', 'textarea'],
        'faq_hero_body' => ['FAQ page hero description', 'textarea'],
        'faq_hero_image_url' => ['FAQ page hero image upload', 'image'],
        'faq_intro' => ['FAQ introduction', 'textarea'],
        'faq_seo_title' => ['FAQ SEO title', 'text'],
        'faq_seo_description' => ['FAQ SEO description', 'textarea'],

        // Gallery page
        'gallery_hero_eyebrow' => ['Gallery page hero eyebrow', 'text'],
        'gallery_hero_title' => ['Gallery page hero heading', 'textarea'],
        'gallery_hero_body' => ['Gallery page hero description', 'textarea'],
        'gallery_hero_image_url' => ['Gallery page hero image upload', 'image'],
        'gallery_intro' => ['Gallery introduction', 'textarea'],
        'gallery_images_title' => ['Photo gallery heading', 'text'],
        'gallery_images_body' => ['Photo gallery description', 'textarea'],
        'gallery_videos_title' => ['Video gallery heading', 'text'],
        'gallery_videos_body' => ['Video gallery description', 'textarea'],
        'gallery_parallax_title' => ['Gallery parallax heading', 'textarea'],
        'gallery_parallax_body' => ['Gallery parallax description', 'textarea'],
        'gallery_parallax_image_url' => ['Gallery parallax image upload', 'image'],
        'gallery_seo_title' => ['Gallery SEO title', 'text'],
        'gallery_seo_description' => ['Gallery SEO description', 'textarea'],

        'contact_hero_eyebrow' => ['Contact page hero eyebrow', 'text'],
        'contact_hero_title' => ['Contact page hero heading', 'textarea'],
        'contact_hero_body' => ['Contact page hero description', 'textarea'],
        'contact_hero_image_url' => ['Contact page hero image upload', 'image'],
        'contact_seo_title' => ['Plan Your Trip SEO title', 'text'],
        'contact_seo_description' => ['Plan Your Trip SEO description', 'textarea'],
        'contact_email' => ['Contact email', 'email'],
        'contact_whatsapp' => ['WhatsApp number (international digits, e.g. 628...)', 'text'],
        'contact_phone_display' => ['Public phone number', 'text'],
        'contact_location' => ['Location label', 'text'],
        'partner_name' => ['Local hosting partner name', 'text'],
        'partner_description' => ['Local hosting partner description', 'textarea'],
        'google_maps_url' => ['Google Maps location & reviews URL', 'url'],
        'social_links' => ['Social media profiles', 'social_links'],

        // Shared settings
        'page_hero_image_url' => ['Fallback image for inner pages', 'image'],
        'seo_default_title' => ['Default SEO title', 'text'],
        'seo_default_description' => ['Default SEO description', 'textarea'],
        'seo_default_image_url' => ['Default social sharing preview image upload', 'image'],
        'terms_seo_title' => ['Terms of Use SEO title', 'text'],
        'terms_seo_description' => ['Terms of Use SEO description', 'textarea'],
        'privacy_seo_title' => ['Privacy Policy SEO title', 'text'],
        'privacy_seo_description' => ['Privacy Policy SEO description', 'textarea'],
        'login_seo_title' => ['Sign In SEO title (noindex page)', 'text'],
        'login_seo_description' => ['Sign In SEO description', 'textarea'],
        'register_seo_title' => ['Register SEO title (noindex page)', 'text'],
        'register_seo_description' => ['Register SEO description', 'textarea'],
        'footer_note' => ['Footer note', 'textarea'],
    ];

    private array $sections = [
        'home' => [
            'label' => 'Homepage',
            'description' => 'Edit the homepage hero, introduction and main homepage section headings. Content records are managed in their own CMS menus.',
            'keys' => ['hero_eyebrow', 'hero_title', 'hero_subtitle', 'hero_cta', 'hero_image_url', 'intro_eyebrow', 'intro_title', 'intro_body', 'value_one', 'value_two', 'value_three'],
        ],
        'home_sections' => [
            'label' => 'Homepage Sections',
            'description' => 'Control headings and supporting text for the homepage destinations, packages, journal and final call-to-action sections.',
            'keys' => ['destinations_eyebrow', 'destinations_title', 'packages_eyebrow', 'packages_title', 'packages_intro', 'journal_eyebrow', 'journal_title', 'cta_eyebrow', 'cta_title', 'cta_body', 'cta_button'],
        ],
        'about' => [
            'label' => 'The Surfcamp Page',
            'description' => 'Manage the hero and main story sections for The Surfcamp page, including their separately uploaded images.',
            'keys' => ['about_hero_eyebrow', 'about_hero_title', 'about_hero_body', 'about_hero_image_url', 'about_section_eyebrow', 'about_title', 'about_body', 'about_image_url', 'about_seo_title', 'about_seo_description'],
        ],
        'packages' => [
            'label' => 'Surf Packages Page',
            'description' => 'Manage the heading, description and local hero image for the Surf Packages page. Individual package prices and images are managed under Packages.',
            'keys' => ['packages_hero_eyebrow', 'packages_hero_title', 'packages_hero_body', 'packages_hero_image_url', 'packages_seo_title', 'packages_seo_description'],
        ],
        'destinations' => [
            'label' => 'Destinations Page',
            'description' => 'Manage the heading, description and local hero image for the Destinations page. Individual destination data is managed under Destinations.',
            'keys' => ['destinations_hero_eyebrow', 'destinations_hero_title', 'destinations_hero_body', 'destinations_hero_image_url', 'destinations_seo_title', 'destinations_seo_description'],
        ],
        'journal' => [
            'label' => 'Journal Page',
            'description' => 'Manage the Journal landing-page text and hero image. Individual articles are managed under Journal.',
            'keys' => ['journal_hero_eyebrow', 'journal_hero_title', 'journal_hero_body', 'journal_hero_image_url', 'journal_seo_title', 'journal_seo_description'],
        ],
        'getting_here' => [
            'label' => 'Getting Here Page',
            'description' => 'Manage the travel guide introduction, hero image, planning reminder and SEO. The step-by-step route is edited separately under Getting Here Steps.',
            'keys' => ['getting_here_hero_eyebrow', 'getting_here_hero_title', 'getting_here_hero_body', 'getting_here_hero_image_url', 'getting_here_intro', 'getting_here_planning_note_title', 'getting_here_planning_note_body', 'getting_here_seo_title', 'getting_here_seo_description'],
        ],
        'stay' => [
            'label' => 'Stay & Accommodation Page',
            'description' => 'Manage the Stay page wording, room-capacity summary, section headings, imagery and SEO. Card title, category, description, optional capacity/configuration, highlights and image are edited in the Stay & Accommodation content menu; internal availability remains in that menu too.',
            'keys' => ['stay_hero_eyebrow', 'stay_hero_title', 'stay_hero_body', 'stay_hero_image_url', 'stay_intro_eyebrow', 'stay_intro_title', 'stay_intro', 'stay_host_label', 'stay_capacity_eyebrow', 'stay_capacity_title', 'stay_capacity_body', 'stay_max_guest_capacity', 'stay_capacity_metric_label', 'stay_bedroom_count', 'stay_bedroom_unit_label', 'stay_room_summary', 'stay_beds_per_room', 'stay_beds_per_room_label', 'stay_beds_summary', 'stay_ensuite_title', 'stay_ensuite_toilet', 'stay_detail_eyebrow', 'stay_detail_title', 'stay_detail_body', 'stay_card_capacity_label', 'stay_card_room_label', 'stay_parallax_eyebrow', 'stay_parallax_title', 'stay_parallax_body', 'stay_parallax_image_url', 'stay_note_title', 'stay_note_body', 'stay_seo_title', 'stay_seo_description'],
        ],
        'faq' => [
            'label' => 'FAQ Page',
            'description' => 'Manage the FAQ page hero, introduction and SEO. Individual questions and answers are managed in the FAQ CMS menu.',
            'keys' => ['faq_hero_eyebrow', 'faq_hero_title', 'faq_hero_body', 'faq_hero_image_url', 'faq_intro', 'faq_seo_title', 'faq_seo_description'],
        ],
        'gallery' => [
            'label' => 'Gallery Page',
            'description' => 'Manage the gallery hero, section headings, parallax panel and SEO. Individual uploaded photo and video entries are managed in the Gallery CMS menu.',
            'keys' => ['gallery_hero_eyebrow', 'gallery_hero_title', 'gallery_hero_body', 'gallery_hero_image_url', 'gallery_intro', 'gallery_images_title', 'gallery_images_body', 'gallery_videos_title', 'gallery_videos_body', 'gallery_parallax_title', 'gallery_parallax_body', 'gallery_parallax_image_url', 'gallery_seo_title', 'gallery_seo_description'],
        ],
        'contact' => [
            'label' => 'Contact & Partner',
            'description' => 'Manage business contact details, Bankvault Mentawai Surf Camp partnership information, and the Google Maps link used by the homepage review call-to-action.',
            'keys' => ['contact_hero_eyebrow', 'contact_hero_title', 'contact_hero_body', 'contact_hero_image_url', 'contact_seo_title', 'contact_seo_description', 'contact_email', 'contact_whatsapp', 'contact_phone_display', 'contact_location', 'partner_name', 'partner_description', 'google_maps_url', 'social_links'],
        ],
        'seo' => [
            'label' => 'SEO & Social',
            'description' => 'Manage default SEO metadata. Social profile links are managed dynamically under Contact & Partner.',
            'keys' => ['seo_default_title', 'seo_default_description', 'seo_default_image_url', 'terms_seo_title', 'terms_seo_description', 'privacy_seo_title', 'privacy_seo_description', 'login_seo_title', 'login_seo_description', 'register_seo_title', 'register_seo_description'],
        ],
        'general' => [
            'label' => 'Shared Design & Footer',
            'description' => 'Manage the fallback hero image shared by inner pages when a page-specific image has not been uploaded, and the site-wide footer note.',
            'keys' => ['page_hero_image_url', 'footer_note'],
        ],
    ];

    public function edit(Request $request)
    {
        $section = (string) $request->query('section', 'home');
        if (!array_key_exists($section, $this->sections)) {
            $section = 'home';
        }

        $fields = Arr::only($this->fields, $this->sections[$section]['keys']);

        return view('admin.settings', [
            'sections' => $this->sections,
            'section' => $section,
            'activeSection' => $this->sections[$section],
            'fields' => $fields,
            'values' => SiteSetting::allValues(),
        ]);
    }

    public function update(Request $request)
    {
        $section = (string) $request->input('section', 'home');
        if (!array_key_exists($section, $this->sections)) {
            $section = 'home';
        }

        $fields = Arr::only($this->fields, $this->sections[$section]['keys']);

        // Empty repeater rows are ignored, allowing an administrator to remove every social link.
        if ($section === 'contact' && $request->boolean('social_links_present')) {
            $rows = $request->input('social_links', []);
            $rows = is_array($rows) ? $rows : [];
            $rows = array_values(array_filter($rows, static fn ($row) => is_array($row) && filled($row['url'] ?? null)));
            $request->merge(['social_links' => $rows]);
        }

        $rules = [];
        foreach ($fields as $key => [$label, $type]) {
            if ($type === 'image') {
                $rules[$key.'_upload'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif'];
                continue;
            }
            if ($type === 'social_links') {
                $rules[$key] = ['nullable', 'array', 'max:12'];
                $rules[$key.'.*.url'] = ['required', 'url', 'starts_with:https://', 'max:2048'];
                continue;
            }

            $rules[$key] = $key === 'google_maps_url'
                ? ['required', 'url', 'starts_with:https://', 'max:2048']
                : match ($type) {
                'email' => ['nullable', 'email', 'max:190'],
                'url' => ['nullable', 'url', 'max:2048'],
                'textarea' => ['nullable', 'string', 'max:5000'],
                'number' => ['nullable', 'integer', 'min:0', 'max:200'],
                default => ['nullable', 'string', 'max:500'],
            };
        }

        $data = $request->validate($rules);

        foreach ($fields as $key => [$label, $type]) {
            if ($type === 'image') {
                $uploadKey = $key.'_upload';
                $current = SiteSetting::getValue($key);
                if ($request->hasFile($uploadKey)) {
                    $newPath = $request->file($uploadKey)->store('site', 'public');
                    $this->deleteStoredImageIfLocal(is_string($current) ? $current : null);
                    SiteSetting::putValue($key, $newPath);
                } elseif (is_string($current) && preg_match('/^(https?:)?\/\//i', $current)) {
                    // Legacy remote image URL values are removed; only uploaded files are kept.
                    SiteSetting::putValue($key, '');
                }
                continue;
            }

            if ($type === 'social_links') {
                $links = [];
                foreach (($data[$key] ?? []) as $socialItem) {
                    $url = trim((string) ($socialItem['url'] ?? ''));
                    if ($url === '') continue;
                    $platform = social_platform_from_url($url);
                    $links[] = ['url' => $url, 'platform' => $platform, 'label' => social_platform_label($platform)];
                }
                SiteSetting::putValue($key, $links);
                continue;
            }

            SiteSetting::putValue($key, $data[$key] ?? '');
        }

        return redirect()->route('admin.settings', ['section' => $section])
            ->with('status', $this->sections[$section]['label'].' settings saved successfully.');
    }

    private function deleteStoredImageIfLocal(?string $path): void
    {
        if (!filled($path) || preg_match('/^(https?:)?\/\//i', $path) || str_starts_with($path, '/') || !str_starts_with($path, 'site/')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
