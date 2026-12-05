@foreach($items as $item)
    @php($galleryIndex = $startIndex + $loop->iteration)
    @if($mediaType === 'image')
        <article class="gallery-photo-card" data-aos="fade-up"><a href="{{ content_image($item->image_path) }}" target="_blank" rel="noopener noreferrer" class="gallery-photo-link" aria-label="Open full image: {{ $item->title }}"><img src="{{ content_image($item->image_path) }}" alt="{{ $item->alt_text ?: $item->title }}" loading="lazy"><span class="gallery-photo-index">{{ str_pad((string) $galleryIndex, 2, '0', STR_PAD_LEFT) }}</span><span class="gallery-photo-open" aria-hidden="true">↗</span></a><div class="gallery-item-caption"><span>PHOTO · {{ str_pad((string) $galleryIndex, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $item->title }}</h3>@if($item->caption)<p>{{ $item->caption }}</p>@endif</div></article>
    @else
        <article class="gallery-video-card" data-aos="fade-up"><div class="gallery-video-frame"><video controls playsinline preload="metadata" @if($item->poster_path) poster="{{ content_image($item->poster_path) }}" @endif><source src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->video_path) }}">Your browser does not support this video.</video><span class="gallery-video-index">{{ str_pad((string) $galleryIndex, 2, '0', STR_PAD_LEFT) }}</span></div><div class="gallery-item-caption"><span>VIDEO · {{ str_pad((string) $galleryIndex, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $item->title }}</h3>@if($item->caption)<p>{{ $item->caption }}</p>@endif</div></article>
    @endif
@endforeach
