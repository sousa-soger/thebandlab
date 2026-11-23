<?php

namespace App\Http\Controllers;

use App\Models\ShopProduct;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EditorialShopController extends Controller
{
    public function index(Request $request): View
    {
        return $this->screen($request, 'shop', 'Shop', ['products' => ShopProduct::where('published', true)->orderBy('position')->orderBy('id')->get()]);
    }

    public function product(Request $request, string $slug): View|RedirectResponse
    {
        $product = $this->getProduct($slug);
        if ($slug !== $product['slug']) {
            return redirect()->route('shop.product', $product['slug'], 301);
        }

        return $this->screen($request, 'product', $product['name'], compact('product'));
    }

    public function add(Request $request, string $slug): RedirectResponse
    {
        $product = $this->getProduct($slug);
        $data = $request->validate([
            'size' => $product['sizes'] ? ['required', Rule::in($product['sizes'])] : ['prohibited'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);
        $size = $data['size'] ?? null;
        $key = $this->lineKey($product['id'], $size);
        $cart = $this->cartContents($request);
        $quantity = ($cart[$key]['quantity'] ?? 0) + (int) $data['quantity'];

        if ($quantity > 20) {
            return back()->withErrors(['quantity' => 'You can add up to 20 of each item and size.'])->withInput();
        }

        $cart[$key] = ['id' => $product['id']] + compact('slug', 'size', 'quantity');
        $request->session()->put('editorial_cart', $cart);

        return to_route('shop.product', $product['slug'])->with('cart_added', true);
    }

    public function cart(Request $request): View
    {
        return $this->screen($request, 'cart', 'Your cart');
    }

    public function update(Request $request): RedirectResponse
    {
        $cart = $this->cartContents($request);
        // A form opened before the upgrade may still submit a slug-based key.
        if (is_string($request->input('item')) && !isset($cart[$request->input('item')])) {
            foreach ($cart as $stableKey => $line) {
                if ($request->input('item') === $line['slug'].($line['size'] ? '-'.strtolower($line['size']) : '')) {
                    $request->merge(['item'=>$stableKey]);
                    break;
                }
            }
        }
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
        $product = ShopProduct::where('published', true)->where('slug', $slug)->first();
        if (!$product) {
            $id = DB::table('content_aliases')->where(['kind' => 'product', 'slug' => $slug])->value('record_id');
            $product = ShopProduct::where('published', true)->findOrFail($id);
        }
        return $product->storefront();
    }

    private function lineKey(int $id, ?string $size): string
    {
        return $id.':'.($size ?? '');
    }

    private function cartContents(Request $request): array
    {
        $stored = $request->session()->get('editorial_cart', []);
        $cart = [];
        foreach ($stored as $line) {
            $line['id'] ??= $this->getProduct($line['slug'])['id'];
            $key = $this->lineKey($line['id'], $line['size'] ?? null);
            $line['quantity'] += $cart[$key]['quantity'] ?? 0;
            $cart[$key] = $line;
        }
        if ($stored !== $cart) $request->session()->put('editorial_cart', $cart);
        return $cart;
    }

    private function lines(Request $request): array
    {
        $lines = [];
        foreach ($this->cartContents($request) as $key => $item) {
            $product = ShopProduct::where('published', true)->findOrFail($item['id'])->storefront();
            $lines[$key] = $product + $item + ['lineTotal' => $item['quantity'] * $product['price']];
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
