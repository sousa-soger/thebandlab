<section class="editorial-commerce">
    <a class="editorial-small" href="{{ route('shop.index') }}">← Continue shopping</a>
    <h1>Your cart.</h1>
    @if($lines)
        <div class="editorial-commerce-grid">
            <ul class="editorial-order-lines">
                @foreach($lines as $key => $item)
                    <li>
                        <div class="editorial-thumbnail" aria-hidden="true"></div>
                        <div>
                            <a href="{{ route('shop.product', $item['slug']) }}">{{ $item['name'] }}</a>
                            @if($item['size'])<p>Size {{ $item['size'] }}</p>@endif
                            <form action="{{ route('shop.update') }}" method="post" class="editorial-cart-update">
                                @csrf
                                <input type="hidden" name="item" value="{{ $key }}">
                                <label>Qty <input type="number" name="quantity" min="1" max="20" value="{{ $item['quantity'] }}" required></label>
                                <button type="submit">Update</button>
                                <button type="submit" formaction="{{ route('shop.update', ['remove' => 1]) }}" formnovalidate>Remove</button>
                            </form>
                        </div>
                        <span>RM{{ number_format($item['lineTotal'] / 100, 2) }}</span>
                    </li>
                @endforeach
            </ul>
            <aside class="editorial-summary">
                <h2>■ Order summary</h2>
                <dl><div><dt>Subtotal</dt><dd>RM{{ number_format($subtotal / 100, 2) }}</dd></div></dl>
                <p>Delivery calculated at checkout.</p>
                <a class="editorial-button editorial-primary" href="{{ route('shop.checkout') }}">[ Checkout ]</a>
            </aside>
        </div>
    @else
        <p>Your cart is empty.</p>
    @endif
</section>
