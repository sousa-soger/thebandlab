<section class="editorial-commerce">
    <h1>Your cart.</h1>
    @if($lines)
        <div class="editorial-commerce-grid">
            <ul class="editorial-order-lines">
                @foreach($lines as $key => $item)
                    <li>
                        <div class="editorial-thumbnail" aria-hidden="true">
                            @if($item['image'])
                                <img src="{{ asset('storage/'.$item['image']) }}" alt="" style="width:100%;height:100%;object-fit:cover">
                            @endif
                        </div>
                        <div class="editorial-cart-item">
                            <a href="{{ route('shop.product', $item['slug']) }}">{{ $item['name'] }}</a>
                            @if($item['size'])<p>Size {{ $item['size'] }}</p>@endif
                        </div>
                            <form action="{{ route('shop.update') }}" method="post" class="editorial-cart-update">
                                @csrf
                                <input type="hidden" name="item" value="{{ $key }}">
                                <div class="editorial-quantity" data-quantity>
                                    <button type="button" data-quantity-step="down" aria-label="Decrease quantity">−</button>
                                    <input type="number" name="quantity" aria-label="Quantity for {{ $item['name'] }}" min="1" max="20" value="{{ $item['quantity'] }}" required>
                                    <button type="button" data-quantity-step="up" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="submit">Update</button>
                                <button type="submit" formaction="{{ route('shop.update', ['remove' => 1]) }}" formnovalidate>Remove</button>
                            </form>
                        <span>RM{{ number_format($item['lineTotal'] / 100, 2) }}</span>
                    </li>
                @endforeach
            </ul>
            <aside class="editorial-summary">
                <h2 class="editorial-gold"><span class="square-marker" aria-hidden="true"></span> Summary</h2>
                <dl>
                    <div><dt>Subtotal</dt><dd>RM{{ number_format($subtotal / 100, 2) }}</dd></div>
                    <div><dt>Delivery</dt><dd>Chosen at checkout</dd></div>
                </dl>
                <a class="editorial-button editorial-primary" href="{{ route('shop.checkout') }}">[ Checkout ]</a>
            </aside>
        </div>
    @else
        <p>Your cart is empty.</p>
    @endif
    <a class="editorial-small editorial-cart-back" href="{{ route('shop.index') }}">← Continue shopping</a>
</section>
