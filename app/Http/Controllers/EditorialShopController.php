<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EditorialShopController extends Controller
{
    public function index(Request $request): View
    {
        return $this->screen($request, 'shop', 'Shop');
    }

    public function product(Request $request, string $slug): View
    {
        return $this->screen($request, 'product', 'Product', ['product' => $this->getProduct($slug)]);
    }

    public function add(Request $request, string $slug): RedirectResponse
    {
        $product = $this->getProduct($slug);
        $data = $request->validate([
            'size' => $product['sizes'] ? ['required', Rule::in($product['sizes'])] : ['prohibited'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);
        $size = $data['size'] ?? null;
        $key = $slug.($size ? '-'.strtolower($size) : '');
        $cart = $request->session()->get('editorial_cart', []);
        $quantity = ($cart[$key]['quantity'] ?? 0) + (int) $data['quantity'];

        if ($quantity > 20) {
            return back()->withErrors(['quantity' => 'You can add up to 20 of each item and size.'])->withInput();
        }

        $cart[$key] = compact('slug', 'size', 'quantity');
        $request->session()->put('editorial_cart', $cart);

        return to_route('shop.product', $slug)->with('cart_added', true);
    }

    public function cart(Request $request): View
    {
        return $this->screen($request, 'cart', 'Your cart');
    }

    public function update(Request $request): RedirectResponse
    {
        $cart = $request->session()->get('editorial_cart', []);
        if ($request->boolean('remove')) {
            $request->merge(['quantity' => 0]);
        }
        $data = $request->validate([
            'item' => ['required', Rule::in(array_keys($cart))],
            'quantity' => ['required', 'integer', 'min:0', 'max:20'],
        ]);
        $key = $data['item'];
        if ((int) $data['quantity'] === 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['quantity'] = (int) $data['quantity'];
        }
        $request->session()->put('editorial_cart', $cart);

        return to_route('shop.cart');
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        if (!$this->lines($request)) {
            return to_route('shop.cart');
        }

        return $this->screen($request, 'checkout', 'Checkout');
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $lines = $this->lines($request);
        if (!$lines) {
            return to_route('shop.cart');
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'delivery' => ['required', 'in:pickup,delivery'],
            'payment' => ['required', 'in:fpx,card,wallet'],
        ]);
        $delivery = $data['delivery'] === 'delivery' ? 1000 : 0;
        $subtotal = array_sum(array_column($lines, 'lineTotal'));
        $name = $data['name'];
        $reference = 'TBL-'.random_int(100000, 999999);
        $request->session()->put('editorial_order', compact('lines', 'subtotal', 'delivery', 'name', 'reference'));
        $request->session()->forget('editorial_cart');

        return to_route('shop.confirmed');
    }

    public function confirmed(Request $request): View|RedirectResponse
    {
        $order = $request->session()->get('editorial_order');
        if (!$order) {
            return to_route('shop.index');
        }

        return $this->screen($request, 'confirmed', 'Order confirmed', compact('order'));
    }

    private function getProduct(string $slug): array
    {
        $entry = config('editorial-shop')[$slug] ?? abort(404);
        [$name, $price, $hasSizes, $status, $description] = $entry;
        $sizes = $hasSizes ? ['S', 'M', 'L', 'XL', 'XXL'] : [];
        $displayPrice = 'RM'.number_format($price / 100, 2);

        return compact('slug', 'name', 'price', 'sizes', 'status', 'description', 'displayPrice');
    }

    private function lines(Request $request): array
    {
        $lines = [];
        foreach ($request->session()->get('editorial_cart', []) as $key => $item) {
            $product = $this->getProduct($item['slug']);
            $lines[$key] = $item + $product + ['lineTotal' => $item['quantity'] * $product['price']];
        }

        return $lines;
    }

    private function screen(Request $request, string $screen, string $title, array $data = []): View
    {
        $lines = $this->lines($request);
        $subtotal = array_sum(array_column($lines, 'lineTotal'));
        $cartCount = array_sum(array_column($lines, 'quantity'));

        return view('site.editorial.layout', $data + compact('screen', 'title', 'lines', 'subtotal', 'cartCount'));
    }
}
