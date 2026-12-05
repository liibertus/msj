@extends('layouts.app')

@section('content')
<section class="container-shell admin-shell">
    <div class="admin-heading-row">
        <div>
            <p class="eyebrow">SITE CONFIGURATION</p>
            <h1>Website settings.</h1>
            <p>Choose the page or purpose you want to manage. Each section saves only its own fields, so other page settings will not be overwritten.</p>
        </div>
    </div>

    @include('admin.partials-nav')

    <nav class="settings-tabs" aria-label="Site settings categories">
        @foreach($sections as $key => $item)
            <a href="{{ route('admin.settings', ['section' => $key]) }}"
               class="settings-tab {{ $section === $key ? 'active' : '' }}"
               data-spa
               @if($section === $key) aria-current="page" @endif>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="settings-section-intro">
        <p class="eyebrow">EDITING CATEGORY</p>
        <h2>{{ $activeSection['label'] }}</h2>
        <p>{{ $activeSection['description'] }}</p>
    </div>

    @php
        $socialRaw = old('social_links', $values['social_links'] ?? '[]');
        $socialLinks = is_array($socialRaw) ? $socialRaw : (json_decode((string) $socialRaw, true) ?: []);
        if (!is_array($socialLinks)) $socialLinks = [];
        if ($socialLinks === []) $socialLinks = [['url' => '']];
        $socialNextIndex = (int) (max(array_keys($socialLinks)) + 1);
    @endphp

    <div class="admin-panel">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" data-spa class="admin-form settings-admin-form">
            @csrf
            @method('PUT')
            <input type="hidden" name="section" value="{{ $section }}">

            <div class="setting-form-grid">
                @foreach($fields as $key => [$label, $type])
                    @php
                        $value = old($key, $values[$key] ?? '');
                        $isImage = $type === 'image';
                        $hasLocalImage = $isImage && filled($value) && !preg_match('/^(https?:)?\/\//i', (string) $value);
                    @endphp
                    <div class="form-field {{ in_array($type, ['textarea', 'image', 'social_links'], true) ? 'form-field-full' : '' }}">
                        @if($type === 'social_links')
                            <p class="settings-social-label">{{ $label }}</p>
                        @else
                            <label for="setting-{{ $key }}">{{ $label }}</label>
                        @endif

                        @if($type === 'social_links')
                            <div class="social-links-editor" data-social-repeater data-next-index="{{ $socialNextIndex }}">
                                <input type="hidden" name="social_links_present" value="1">
                                <p class="admin-help">Add one HTTPS profile link per row. The platform name and matching icon are detected automatically from the URL. You can add up to 12 links or remove every row to hide social links from the footer.</p>
                                <div class="social-link-rows" data-social-rows>
                                    @foreach($socialLinks as $socialIndex => $socialLink)
                                        @php
                                            $socialUrl = is_array($socialLink) ? (string) ($socialLink['url'] ?? '') : '';
                                            $socialPlatform = social_platform_from_url($socialUrl);
                                            $socialLabel = social_platform_label($socialPlatform);
                                            $socialError = $errors->first('social_links.'.$socialIndex.'.url');
                                        @endphp
                                        <div class="social-link-row" data-social-row>
                                            <div class="social-link-url-field">
                                                <label for="social-link-{{ $socialIndex }}">Profile URL</label>
                                                <input id="social-link-{{ $socialIndex }}" type="url" name="social_links[{{ $socialIndex }}][url]" value="{{ $socialUrl }}" placeholder="https://www.instagram.com/yourprofile/" data-social-url autocomplete="url">
                                                <p class="admin-help" data-social-detection>{{ $socialUrl !== '' ? 'Detected platform: '.$socialLabel : 'Platform will be detected when you enter a link.' }}</p>
                                                @if($socialError)<span class="field-error">{{ $socialError }}</span>@endif
                                            </div>
                                            <div class="social-link-row-actions">
                                                <span class="social-platform-preview" data-social-preview data-platform="{{ $socialPlatform }}" aria-label="Detected platform: {{ $socialLabel }}">
                                                    <span data-social-glyph>{{ ['instagram' => '◎', 'facebook' => 'f', 'tiktok' => '♪', 'youtube' => '▶', 'x' => '𝕏', 'whatsapp' => '◔', 'linkedin' => 'in', 'pinterest' => 'P', 'threads' => '@', 'telegram' => '➤', 'twitch' => '▣', 'discord' => '◉', 'snapchat' => 'S', 'spotify' => '≋', 'website' => '↗'][$socialPlatform] ?? '↗' }}</span>
                                                </span>
                                                <span class="social-platform-label" data-social-label>{{ $socialLabel }}</span>
                                                <button type="button" class="small-action" data-social-remove>Remove</button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="button button-outline social-add-button" data-social-add><span aria-hidden="true">＋</span> Add social link</button>
                                <template data-social-template>
                                    <div class="social-link-row" data-social-row>
                                        <div class="social-link-url-field">
                                            <label for="social-link-__INDEX__">Profile URL</label>
                                            <input id="social-link-__INDEX__" type="url" name="social_links[__INDEX__][url]" value="" placeholder="https://www.instagram.com/yourprofile/" data-social-url autocomplete="url">
                                            <p class="admin-help" data-social-detection>Platform will be detected when you enter a link.</p>
                                        </div>
                                        <div class="social-link-row-actions">
                                            <span class="social-platform-preview" data-social-preview data-platform="website" aria-label="Detected platform: Website"><span data-social-glyph>↗</span></span>
                                            <span class="social-platform-label" data-social-label>Website</span>
                                            <button type="button" class="small-action" data-social-remove>Remove</button>
                                        </div>
                                    </div>
                                </template>
                                @error('social_links')<span class="field-error">{{ $message }}</span>@enderror
                            </div>
                        @elseif($type === 'textarea')
                            <textarea id="setting-{{ $key }}" name="{{ $key }}" rows="5">{{ $value }}</textarea>
                        @elseif($isImage)
                            <label for="setting-{{ $key }}">{{ $label }} <span class="optional-field-label">(optional)</span></label>
                            @include('admin.partials.image-upload', [
                                'inputId' => 'setting-'.$key,
                                'inputName' => $key.'_upload',
                                'imageLabel' => $label,
                                'currentImagePath' => $hasLocalImage ? $value : null,
                                'errorKey' => $key.'_upload',
                            ])
                        @else
                            <input id="setting-{{ $key }}" type="{{ $type }}" name="{{ $key }}" value="{{ $value }}">
                            @if($key === 'google_maps_url')
                                <p class="admin-help">Paste the public Google Maps link for Bankvault Mentawai Surf Camp. Use an HTTPS link; this URL powers the “Read Google Reviews” section on the homepage.</p>
                            @endif
                        @endif

                        @error($key)
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                @endforeach
            </div>

            <div class="admin-form-actions">
                <button class="button button-dark" type="submit">Save {{ $activeSection['label'] }} <span>↗</span></button>
            </div>
        </form>
    </div>
</section>
@endsection
