@extends('layouts.app')

@section('content')
<section class="container-shell admin-shell">
    <div class="admin-heading-row">
        <div>
            <p class="eyebrow">CONTENT MANAGEMENT / {{ strtoupper($type) }}</p>
            <h1>{{ $isEdit ? 'Edit' : 'Create' }} {{ strtolower($resource['singular']) }}.</h1>
            <p>Changes are saved to the database. New stay details, FAQs and gallery media publish automatically. Journal can be saved as a draft and packages can be disabled.</p>
            @if($type === 'facilities')
                <p class="admin-help admin-form-context">Public Stay cards use the category, title, description, optional capacity/configuration, highlights and uploaded image below. Availability status is kept for internal management.</p>
            @endif
        </div>
        <a href="{{ route('admin.content.index', $type) }}" class="button button-outline" data-spa>← Back to list</a>
    </div>

    @include('admin.partials-nav')

    <div class="admin-panel">
        <form action="{{ $isEdit ? route('admin.content.update', [$type, $record->id]) : route('admin.content.store', $type) }}"
              method="POST" enctype="multipart/form-data" data-spa class="admin-form">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            @php
                // Keep configured field names (title, slug, package_id, etc.) as keys inside every group.
                // The form uses these keys for input names and to load each record's saved attributes.
                $fieldGroups = collect($resource['fields'])
                    ->groupBy(fn ($field) => $field['section'] ?? 'Content', true);
            @endphp
            @foreach($fieldGroups as $groupTitle => $groupFields)
                @if($type === 'facilities')
                    <section class="admin-form-section">
                        <div class="admin-form-section-heading"><h2>{{ $groupTitle }}</h2>
                            @if($groupTitle === 'Card content')<p>The public card label, heading and main description.</p>
                            @elseif($groupTitle === 'Room details')<p>Optional details appear only when a value is entered.</p>
                            @else<p>Use an approved local image and keep availability status for internal management.</p>@endif
                        </div>
                @endif
                <div class="form-grid">
                @foreach($groupFields as $name => $field)
                    @php
                        $value = old($name, $record->getAttribute($name));
                        $fieldType = $field['type'] ?? 'text';
                        $isImage = $fieldType === 'image';
                        $isVideo = $fieldType === 'video';
                        $dependsOn = $field['depends_on'] ?? null;
                        $dependsValue = (string) ($field['depends_value'] ?? '');
                        $dependencySourceValue = (string) old($dependsOn ?? '', $record->getAttribute($dependsOn ?? '') ?? '');
                        $dependencyHidden = $dependsOn && $dependencySourceValue !== $dependsValue;
                        $hasLocalImage = $isImage && filled($value) && !preg_match('/^(https?:)?\/\//i', (string) $value);
                        $isRequired = str_contains($field['rules'] ?? '', 'required');
                    @endphp
                    <div class="form-field {{ in_array($fieldType, ['textarea', 'image', 'video', 'checkbox', 'repeater'], true) ? 'form-field-full' : '' }} {{ $dependsOn ? 'form-field-conditional' : '' }}" @if($dependsOn) data-admin-conditional-field data-depends-on="{{ $dependsOn }}" data-depends-value="{{ $dependsValue }}" @if($dependencyHidden) hidden @endif @endif>
                        @if($fieldType === 'checkbox')
                            <div class="checkbox-field">
                                <input type="checkbox" id="field-{{ $name }}" name="{{ $name }}" value="1" @checked((bool) ($value ?? ($field['default'] ?? false)))>
                                <label for="field-{{ $name }}">{{ $field['label'] }}</label>
                            </div>
                        @elseif($fieldType === 'textarea')
                            <label for="field-{{ $name }}">{{ $field['label'] }}</label>
                            <textarea id="field-{{ $name }}" name="{{ $name }}" rows="6"
                                @if($name === 'title') data-slug-source="{{ $type }}" @endif
                                @if($isRequired) required @endif>{{ is_array($value) ? implode("\n", $value) : $value }}</textarea>
                        @elseif($fieldType === 'select')
                            <label for="field-{{ $name }}">{{ $field['label'] }}</label>
                            <select id="field-{{ $name }}" name="{{ $name }}" @if($isRequired) required @endif>
                                <option value="">Choose {{ strtolower($field['label']) }}…</option>
                                @foreach(($field['options'] ?? ($fieldOptions[$name] ?? [])) as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
                                @endforeach
                            </select>
                        @elseif($fieldType === 'repeater')
                            @php $repeaterItems = is_array($value) ? $value : []; @endphp
                            <label for="field-{{ $name }}-0">{{ $field['label'] }}</label>
                            <div class="admin-repeater" data-admin-repeater data-repeater-name="{{ $name }}" data-next-index="{{ count($repeaterItems) }}">
                                <input type="hidden" name="{{ $name }}_present" value="1">
                                @if(isset($field['help']))<p class="admin-help">{{ $field['help'] }}</p>@endif
                                <div class="admin-repeater-rows" data-repeater-rows>
                                    @forelse($repeaterItems as $itemIndex => $itemValue)
                                        <div class="admin-repeater-row" data-repeater-row>
                                            <input id="field-{{ $name }}-{{ $itemIndex }}" type="text" name="{{ $name }}[{{ $itemIndex }}]" value="{{ $itemValue }}" maxlength="250" placeholder="e.g. Minimum 7 nights" aria-label="{{ $field['label'] }} item {{ $itemIndex + 1 }}">
                                            <button type="button" class="small-action small-action-danger" data-repeater-remove>Remove</button>
                                        </div>
                                    @empty
                                        <div class="admin-repeater-row" data-repeater-row>
                                            <input id="field-{{ $name }}-0" type="text" name="{{ $name }}[0]" value="" maxlength="250" placeholder="e.g. Minimum 7 nights" aria-label="{{ $field['label'] }} item 1">
                                            <button type="button" class="small-action small-action-danger" data-repeater-remove>Remove</button>
                                        </div>
                                    @endforelse
                                </div>
                                <template data-repeater-template>
                                    <div class="admin-repeater-row" data-repeater-row>
                                        <input id="field-{{ $name }}-__INDEX__" type="text" name="{{ $name }}[__INDEX__]" value="" maxlength="250" placeholder="e.g. Minimum 7 nights" aria-label="{{ $field['label'] }} item __INDEX_LABEL__">
                                        <button type="button" class="small-action small-action-danger" data-repeater-remove>Remove</button>
                                    </div>
                                </template>
                                <button type="button" class="button button-outline social-add-button" data-repeater-add><span aria-hidden="true">＋</span> Add condition</button>
                            </div>
                        @elseif($isImage)
                            <label for="field-{{ $name }}">{{ $field['label'] }} <span class="optional-field-label">(optional)</span></label>
                            @include('admin.partials.image-upload', [
                                'inputId' => 'field-'.$name,
                                'inputName' => $name.'_upload',
                                'imageLabel' => $field['label'],
                                'currentImagePath' => $hasLocalImage ? $value : null,
                                'errorKey' => $name.'_upload',
                            ])
                        @elseif($isVideo)
                            <label for="field-{{ $name }}">{{ $field['label'] }} <span class="optional-field-label">(optional)</span></label>
                            @include('admin.partials.video-upload', [
                                'inputId' => 'field-'.$name,
                                'inputName' => $name.'_upload',
                                'currentVideoPath' => $value,
                                'currentPosterPath' => $record->poster_path ?? null,
                                'errorKey' => $name.'_upload',
                            ])
                        @else
                            <label for="field-{{ $name }}">{{ $field['label'] }}</label>
                            <input id="field-{{ $name }}"
                                type="{{ $fieldType === 'slug' ? 'text' : $fieldType }}"
                                name="{{ $name }}"
                                value="{{ $fieldType === 'datetime-local' && $value ? \Illuminate\Support\Carbon::parse($value)->format('Y-m-d\TH:i') : (is_array($value) ? implode(', ', $value) : $value) }}"
                                @if(isset($field['step'])) step="{{ $field['step'] }}" @endif
                                @if($name === 'title') data-slug-source="{{ $type }}" @endif
                                @if($fieldType === 'slug') data-slug-target="{{ $type }}" @endif
                                @if($isRequired) required @endif>
                        @endif

                        @if(isset($field['help']) && $fieldType === 'repeater')
                            {{-- Help is rendered with the repeater controls above. --}}
                        @elseif(isset($field['help']) && $fieldType === 'checkbox')
                            <p class="admin-help checkbox-help">{{ $field['help'] }}</p>
                        @elseif(isset($field['help']) && !in_array($fieldType, ['image', 'video', 'checkbox'], true))
                            <p class="admin-help">{{ $field['help'] }}</p>
                        @endif

                        @error($name)
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                @endforeach
                </div>
                @if($type === 'facilities')
                    </section>
                @endif
            @endforeach

            <div class="admin-form-actions">
                <button class="button button-dark" type="submit">{{ $isEdit ? 'Save changes' : 'Create record' }} <span>↗</span></button>
                <a class="button button-outline" href="{{ route('admin.content.index', $type) }}" data-spa>Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection
