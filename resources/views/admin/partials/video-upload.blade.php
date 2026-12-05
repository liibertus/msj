@php
    $currentVideoPath = (string) ($currentVideoPath ?? '');
    $hasStoredVideo = $currentVideoPath !== '' && ! preg_match('/^(https?:)?\/\//i', $currentVideoPath) && \Illuminate\Support\Facades\Storage::disk('public')->exists($currentVideoPath);
    $storedVideoUrl = $hasStoredVideo ? \Illuminate\Support\Facades\Storage::disk('public')->url($currentVideoPath) : null;
    $fallbackPoster = asset('images/mentawai-upload-placeholder.svg');
    $posterPath = (string) ($currentPosterPath ?? '');
    $hasStoredPoster = $posterPath !== '' && ! preg_match('/^(https?:)?\/\//i', $posterPath) && \Illuminate\Support\Facades\Storage::disk('public')->exists($posterPath);
@endphp
<div class="video-upload-component" data-video-upload>
    <label for="{{ $inputId }}" class="video-upload-dropzone" data-video-dropzone tabindex="0" role="button">
        <input id="{{ $inputId }}" class="video-upload-native" type="file" name="{{ $inputName }}" accept="video/mp4,video/webm,video/quicktime,video/x-m4v,.mp4,.webm,.mov,.m4v" data-video-input>
        <span class="video-upload-symbol" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m9 6 10 6-10 6z"/><rect x="3" y="3" width="18" height="18" rx="3"/></svg></span>
        <strong>Upload / Drag &amp; Drop Video</strong><span>MP4 · WebM · MOV</span><small>Optional. No application-level file-size limit; your PHP/server settings may still impose one.</small>
        <span class="video-upload-filename" data-video-filename>{{ $hasStoredVideo ? basename($currentVideoPath) : 'No video selected.' }}</span>
    </label>
    <div class="video-upload-preview-grid">
        <section class="video-preview-panel"><div class="image-preview-heading"><strong>Current video</strong><span>{{ $hasStoredVideo ? 'Saved' : 'Empty' }}</span></div>
            <div class="video-preview-frame">@if($hasStoredVideo)<video controls preload="metadata" @if($hasStoredPoster) poster="{{ content_image($currentPosterPath) }}" @endif><source src="{{ $storedVideoUrl }}">Your browser does not support this video.</video>@else<img src="{{ $fallbackPoster }}" alt="Default Mentawai ocean artwork">@endif</div>
            <p class="image-preview-caption">{{ $hasStoredVideo ? 'This video remains saved unless you replace it.' : 'No video is saved yet.' }}</p>
        </section>
        <section class="video-preview-panel"><div class="image-preview-heading"><strong>Replacement preview</strong><span>Optional</span></div><div class="video-preview-frame" data-new-video-wrap><video controls preload="metadata" data-new-video-preview hidden></video><div class="video-preview-empty" data-new-video-empty><img src="{{ $fallbackPoster }}" alt="Preview artwork"><span>Choose a video to preview it here.</span></div></div><p class="image-preview-caption" data-new-video-caption>No new video selected. Nothing will be replaced.</p><button type="button" class="small-action" data-video-clear hidden>Clear selection</button></section>
    </div>
    @error($errorKey ?? $inputName)<span class="field-error">{{ $message }}</span>@enderror
</div>
