<section class="editorial-commerce">
    <form method="post" action="{{ route('shop.order') }}" class="editorial-commerce-grid" data-checkout data-subtotal="{{ $subtotal }}">
        @csrf
        <div class="editorial-checkout-fields">
            <div><a class="editorial-small" href="{{ route('shop.cart') }}">← Back to cart</a><h1>Checkout.</h1></div>
            <fieldset class="editorial-checkout-details">
                <legend>01 · Your details</legend>
                <label>Full name * <input name="name" autocomplete="name" value="{{ old('name') }}" maxlength="120" required></label>
                <label>WhatsApp number * <input name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}" maxlength="40" required></label>
                <label>Email (for your receipt) * <input name="email" type="email" autocomplete="email" value="{{ old('email') }}" maxlength="190" required></label>
            </fieldset>
            <fieldset>
                <legend>02 · Delivery</legend>
                <label><input name="delivery" type="radio" value="pickup" @checked(old('delivery', 'pickup') === 'pickup')> Pick up at a rehearsal or concert in Kuching <span>Free</span></label>
                <label><input name="delivery" type="radio" value="delivery" @checked(old('delivery') === 'delivery')> Delivery within Malaysia <span>RM10.00</span></label>
            </fieldset>
            <fieldset>
                <legend>03 · Payment</legend>
                @foreach(['fpx' => ['FPX online banking', 'All Malaysian banks'], 'card' => ['Credit or debit card', 'Visa · Mastercard'], 'wallet' => ['E-wallet', 'Supported wallets']] as $method => [$name, $detail])
                    <label><input name="payment" type="radio" value="{{ $method }}" @checked(old('payment', 'fpx') === $method)> {{ $name }} <span>{{ $detail }}</span></label>
                @endforeach
            </fieldset>
        </div>
        <aside class="editorial-summary">
            <h2 class="editorial-gold"><span class="square-marker" aria-hidden="true"></span> Your order</h2>
            <dl>
                @foreach($lines as $item)
                    <div><dt>{{ $item['quantity'] }} × {{ $item['name'] }}</dt><dd>RM{{ number_format($item['lineTotal'] / 100, 2) }}</dd></div>
                @endforeach
                <div><dt>Subtotal</dt><dd>RM{{ number_format($subtotal / 100, 2) }}</dd></div>
                <div><dt>Delivery</dt><dd data-delivery>{{ old('delivery') === 'delivery' ? 'RM10.00' : 'Free' }}</dd></div>
                <div><dt>Total</dt><dd data-total>RM{{ number_format(($subtotal + (old('delivery') === 'delivery' ? 1000 : 0)) / 100, 2) }}</dd></div>
            </dl>
            <button class="editorial-button editorial-primary">[ Confirm demo order ]</button>
            <p>Prototype: no payment is taken. On the live site this step hands over to the payment gateway.</p>
        </aside>
    </form>
</section>
