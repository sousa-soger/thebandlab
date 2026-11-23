<section class="editorial-commerce editorial-confirmed">
    <p class="editorial-small editorial-gold"><span class="square-pair" aria-hidden="true"></span> Demo order confirmed · {{ $order['reference'] }}</p>
    <h1>Thank you, {{ $order['name'] }}.</h1>
    <p class="editorial-lede">Your demo order is complete. No payment was taken.</p>
    <div class="flex flex-wrap justify-center gap-3">
        <a href="{{ route('shop.index') }}" class="editorial-button editorial-primary">[ Back to the shop ]</a>
        <a href="{{ route('editorial.concerts') }}" class="editorial-button">[ See upcoming concerts ]</a>
    </div>
    <details class="editorial-summary">
        <summary class="editorial-small">Your order · RM{{ number_format(($order['subtotal'] + $order['delivery']) / 100, 2) }}</summary>
        <dl>
            @foreach($order['lines'] as $item)
                <div><dt>{{ $item['quantity'] }} × {{ $item['name'] }} @if($item['size']) · {{ $item['size'] }} @endif</dt><dd>RM{{ number_format($item['lineTotal'] / 100, 2) }}</dd></div>
            @endforeach
            <div><dt>Delivery</dt><dd>{{ $order['delivery'] ? 'RM10.00' : 'Free pickup in Kuching' }}</dd></div>
            <div><dt>Total</dt><dd>RM{{ number_format(($order['subtotal'] + $order['delivery']) / 100, 2) }}</dd></div>
        </dl>
    </details>
</section>
