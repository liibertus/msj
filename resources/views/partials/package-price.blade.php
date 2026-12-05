@php($normalPrice = $package->crossedOutPrice())
<div class="package-price {{ $normalPrice !== null ? 'has-sale' : '' }}">
    @if($normalPrice !== null)
        <span class="package-normal-price">€{{ number_format($normalPrice, 0) }} normal price</span>
        <span class="sale-price-flag">Sale price</span>
    @endif
    <span class="currency">€</span>
    <strong>{{ number_format($package->displayPrice(), 0) }}</strong>
    <span class="per-night">/ {{ $package->duration_label }}</span>
</div>
