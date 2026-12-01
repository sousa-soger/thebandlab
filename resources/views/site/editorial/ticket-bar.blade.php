@php
    $priceMode = $section['price_mode'] ?? 'single';
    $offers = $priceMode === 'categories' ? collect($item->ticket_offers) : collect();
    $formatAmount = fn ($price) => number_format($price, floor((float) $price) === (float) $price ? 0 : 2);
    $priceLabel = match ($priceMode) {
        'categories' => $offers->isNotEmpty() ? 'From RM'.$formatAmount($offers->min('price')) : '',
        'single' => trim((string) $item->price),
        default => '',
    };
@endphp

@if($priceLabel !== '' || $item->primary_cta_url || $item->secondary_cta_url)
    <div class="item-price">
        @if($offers->isNotEmpty())
            <details class="item-price-details">
                <summary class="item-price-summary">
                    @include('site.editorial.ticket-price', ['label' => $priceLabel])
                    <span class="item-price-toggle">
                        <span class="item-price-expand">View prices</span>
                        <span class="item-price-collapse">Hide prices</span>
                    </span>
                </summary>
                <dl class="item-price-options" tabindex="0" aria-label="Ticket categories">
                    @foreach($offers as $offer)
                        <div>
                            <dt>{{ $offer['name'] }}</dt>
                            <dd>@include('site.editorial.ticket-price', ['label' => 'RM'.$formatAmount($offer['price'])])</dd>
                        </div>
                    @endforeach
                </dl>
            </details>
        @elseif($priceLabel !== '')
            @include('site.editorial.ticket-price', ['label' => $priceLabel])
        @endif
        @include('site.editorial.item-buttons')
    </div>
@endif
