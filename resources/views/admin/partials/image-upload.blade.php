@php
    $fallbackUploadImage = asset('images/mentawai-upload-placeholder.svg');
    $hasStoredUploadImage = filled($currentImagePath ?? null) && ! preg_match('/^(https?:)?\/\//i', (string) $currentImagePath) && \Illuminate\Support\Facades\Storage::disk('public')->exists((string) $currentImagePath);
    $storedImagePreview = $hasStoredUploadImage ? content_image((string) $currentImagePath) : $fallbackUploadImage;
@endphp
<div class="image-upload-component" data-image-upload>
    <div class="image-upload-dropzone" data-image-dropzone role="button" tabindex="0" aria-label="Choose or drop an image for {{ $imageLabel }}">
        <input
            id="{{ $inputId }}"
            class="image-upload-native"
            type="file"
            name="{{ $inputName }}"
            accept="image/jpeg,image/png,image/webp,image/avif"
            data-image-input
            tabindex="-1"
            aria-label="{{ $imageLabel }}"
        >
        <span class="image-upload-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none"><path d="M12 16V4m0 0L7.5 8.5M12 4l4.5 4.5M4 15.5v3A1.5 1.5 0 0 0 5.5 20h13a1.5 1.5 0 0 0 1.5-1.5v-3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
        <strong>Upload / Drag &amp; Drop</strong>
        <span class="image-upload-divider">or</span>
        <button type="button" class="button button-outline image-upload-browse" data-image-browse>Browse images</button>
        <span class="image-upload-filename" data-image-filename aria-live="polite">No replacement selected — image is optional.</span>
    </div>
    <p class="admin-help image-upload-help">Optional. Supported formats: JPG, PNG, WebP or AVIF. No application-level file-size limit is set; PHP and hosting upload limits may still apply. Existing images remain saved unless you choose a replacement.</p>

    <div class="image-upload-preview-grid">
        <section class="image-preview-panel" aria-label="Current image preview">
            <div class="image-preview-heading"><strong>{{ $hasStoredUploadImage ? 'Current image' : 'Default image' }}</strong><span>{{ $hasStoredUploadImage ? 'Saved' : 'Fallback' }}</span></div>
            <div class="image-preview-frame">
                <img src="{{ $storedImagePreview }}" alt="{{ $hasStoredUploadImage ? 'Currently saved image' : 'Default Mentawai ocean and palm illustration' }}" data-current-image-preview loading="lazy">
            </div>
            <p class="image-preview-caption" data-current-image-caption>{{ $hasStoredUploadImage ? 'This is the image currently saved. It will stay in use unless you select a replacement.' : 'No image is saved yet. The local Mentawai wave-and-palm artwork will be used on the website.' }}</p>
        </section>
        <section class="image-preview-panel" aria-label="Replacement image preview">
            <div class="image-preview-heading"><strong>Replacement preview</strong><span>Optional</span></div>
            <div class="image-preview-frame image-new-preview-frame">
                <img src="{{ $fallbackUploadImage }}" alt="Selected replacement image preview" data-new-image-preview hidden>
                <div class="image-preview-empty" data-new-image-empty>
                    <img src="{{ $fallbackUploadImage }}" alt="Default preview artwork" loading="lazy">
                    <span>Choose an image above to preview it here.</span>
                </div>
            </div>
            <p class="image-preview-caption" data-new-image-caption>No new image selected. Nothing will be replaced.</p>
            <button type="button" class="small-action image-clear-selection" data-image-clear hidden>Clear selection</button>
        </section>
    </div>
    @error($errorKey ?? $inputName)
        <span class="field-error">{{ $message }}</span>
    @enderror
</div>
