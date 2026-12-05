@if(isset($activePromotion) && $activePromotion && $activePromotion->package)
    @php
        $promoWhatsappNumber = preg_replace('/\D+/', '', (string) site_setting('contact_whatsapp', '6282315509025'));
        if (str_starts_with($promoWhatsappNumber, '0')) $promoWhatsappNumber = '62'.substr($promoWhatsappNumber, 1);
        if (strlen($promoWhatsappNumber) < 8) $promoWhatsappNumber = '6282315509025';

        $promoCurrentPrice = $activePromotion->currentPrice();
        $promoOriginalPrice = $activePromotion->originalPrice();
        $promoDiscountAmount = $activePromotion->discountAmount();
        $promoDiscountLabel = $activePromotion->discountLabel();

        $promoWhatsappLines = [
            'Hello Mentawai Surf Journey, I would like to ask about this package:',
            '',
            'Promotion: '.$activePromotion->title,
            'Package: '.$activePromotion->package->title,
        ];
        if ($promoDiscountAmount !== null && $promoOriginalPrice !== null) {
            $promoWhatsappLines[] = 'Normal price: €'.number_format($promoOriginalPrice, 2).' per person / night';
            $promoWhatsappLines[] = 'Sale price: €'.number_format($promoCurrentPrice, 2).' per person / night';
            $promoWhatsappLines[] = 'Saving: €'.number_format($promoDiscountAmount, 2).' per person / night';
        } else {
            $promoWhatsappLines[] = 'Package price: €'.number_format($promoCurrentPrice, 2).' per person / night';
        }
        if (is_array($activePromotion->terms_conditions) && count($activePromotion->terms_conditions)) {
            $promoWhatsappLines[] = '';
            $promoWhatsappLines[] = 'Offer conditions:';
            foreach ($activePromotion->terms_conditions as $condition) $promoWhatsappLines[] = '- '.$condition;
        }
        $promoWhatsappLines[] = '';
        $promoWhatsappLines[] = 'Please confirm availability and booking details.';
        $promoWhatsappUrl = 'https://wa.me/'.$promoWhatsappNumber.'?text='.rawurlencode(implode("\n", $promoWhatsappLines));
    @endphp
<div class="promotion-modal" data-promotion-modal data-promotion-id="{{ $activePromotion->id }}" hidden aria-hidden="true">
    <button type="button" class="promotion-modal-backdrop" data-promotion-close aria-label="Close promotion"></button>
    <section class="promotion-dialog" role="dialog" aria-modal="true" aria-labelledby="promotion-title-{{ $activePromotion->id }}" aria-describedby="promotion-description-{{ $activePromotion->id }}">
        <button type="button" class="promotion-close" data-promotion-close aria-label="Close promotion">×</button>
        <div class="promotion-visual">
            <img src="{{ content_image($activePromotion->image_path) }}" alt="{{ $activePromotion->title }}" loading="lazy">
            <span class="promotion-art-caption">Mentawai Surf Journey · Special offer</span>
        </div>
        <div class="promotion-content">
            <p class="eyebrow"><span class="eyebrow-dot"></span> {{ $promoDiscountAmount !== null ? 'LIMITED-TIME SURF OFFER' : 'FEATURED SURF PACKAGE' }}</p>
            <h2 id="promotion-title-{{ $activePromotion->id }}">{{ $activePromotion->title }}</h2>
            <p class="promotion-description" id="promotion-description-{{ $activePromotion->id }}">{{ $activePromotion->description }}</p>
            @if($promoDiscountLabel)
                <span class="promotion-discount-pill">{{ $promoDiscountLabel }}</span>
            @endif
            <div class="promotion-price-row">
                @if($promoOriginalPrice !== null)
                    <s>€{{ number_format($promoOriginalPrice, 0) }}</s>
                @endif
                <strong>€{{ number_format($promoCurrentPrice, 0) }}</strong>
                <small>{{ $activePromotion->package->title }} · per person / night</small>
            </div>
            @if(is_array($activePromotion->terms_conditions) && count($activePromotion->terms_conditions))
                <div class="promotion-conditions">
                    <strong>Offer conditions</strong>
                    <ul>@foreach($activePromotion->terms_conditions as $condition)<li>{{ $condition }}</li>@endforeach</ul>
                </div>
            @endif
            <div class="promotion-actions">
                <a href="{{ $promoWhatsappUrl }}" class="button button-dark" target="_blank" rel="noopener noreferrer">Ask about this offer on WhatsApp <span>↗</span></a>
                <button type="button" class="promotion-later" data-promotion-close>Maybe later</button>
            </div>
        </div>
    </section>
</div>
@endif
