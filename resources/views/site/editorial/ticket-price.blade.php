@if(preg_match('/\A(?:(from)\s+)?(?:(RM)(\h*))?([0-9]+(?:,[0-9]{3})*(?:\.[0-9]{1,2})?)\z/i', $label, $priceParts))
    <span class="item-price-text">@if($priceParts[1] !== '')<span class="item-price-prefix">{{ $priceParts[1] }}</span> @endif<span class="item-price-amount"><span class="item-price-currency">RM</span>{{ $priceParts[3] }}<span class="item-price-number">{{ $priceParts[4] }}</span></span></span>
@else
    <span class="item-price-text">{{ $label }}</span>
@endif
