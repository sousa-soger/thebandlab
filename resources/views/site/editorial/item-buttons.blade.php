@if($item->primary_cta_url || $item->secondary_cta_url)
    <div class="item-cta-group">
        @if($item->primary_cta_url)
            <a class="editorial-button editorial-primary" href="{{ $item->primary_cta_url }}" @if(str_starts_with($item->primary_cta_url, 'http')) target="_blank" rel="noopener" @endif @if($item->slug === 'enchanted-christmas' || str_contains($item->primary_cta_url, 't2u.asia/e/50852')) data-track="buy_tickets" @endif>[ {{ $item->primary_cta_label ?: 'Buy tickets' }} ]</a>
        @endif
        @if($item->secondary_cta_url)
            <a class="editorial-button" href="{{ $item->secondary_cta_url }}" @if(str_starts_with($item->secondary_cta_url, 'http')) target="_blank" rel="noopener" @endif @if($item->slug === 'enchanted-christmas' || str_contains($item->secondary_cta_url, 't2u.asia/e/52940')) data-track="gift_a_seat" @endif>[ {{ $item->secondary_cta_label ?: 'Learn more' }} ]</a>
        @endif
    </div>
@endif
