@foreach($destinations as $destination)
    @php($destinationIndex = $startIndex + $loop->iteration)
    <article class="destination-card destination-grid-card" data-aos="fade-up" data-aos-delay="{{ (($destinationIndex - 1) % 3) * 70 }}">
        <a class="destination-image destination-index-image" href="{{ route('destinations.show', $destination->slug) }}" data-spa aria-label="Explore {{ $destination->title }}">
            <img src="{{ content_image($destination->image_path) }}" alt="{{ $destination->title }} — Mentawai Islands destination guide" loading="lazy">
            <span class="destination-image-index">{{ str_pad((string) $destinationIndex, 2, '0', STR_PAD_LEFT) }}</span>
            <span class="destination-image-label">ISLAND GUIDE</span>
            <span class="image-arrow" aria-hidden="true">↗</span>
        </a>
        <div class="destination-card-copy">
            <p class="card-location"><span class="destination-location-dot" aria-hidden="true"></span>{{ $destination->location ?: 'Mentawai Islands, Indonesia' }}</p>
            <h3><a href="{{ route('destinations.show', $destination->slug) }}" data-spa>{{ $destination->title }}</a></h3>
            <p>{{ $destination->excerpt }}</p>
            <div class="destination-index-card-bottom">
                <span>DESTINATION {{ str_pad((string) $destinationIndex, 2, '0', STR_PAD_LEFT) }}</span>
                <a href="{{ route('destinations.show', $destination->slug) }}" class="card-link" data-spa>Explore guide <span>↗</span></a>
            </div>
        </div>
    </article>
@endforeach
