<?php

use App\Http\Controllers\Admin\GoogleWorkspaceAuthController;
use App\Http\Controllers\EditorialShopController;
use App\Models\EditorialItem;
use App\Models\Redirect;
use App\Models\SitePage;
use Illuminate\Support\Facades\Route;

Route::middleware([\App\Http\Middleware\EnsureAdminEnabled::class, 'guest'])->group(function (): void {
    Route::get('/admin/auth/google', [GoogleWorkspaceAuthController::class, 'redirect'])
        ->name('admin.auth.google.redirect');
    Route::get('/admin/auth/google/callback', [GoogleWorkspaceAuthController::class, 'callback'])
        ->name('admin.auth.google.callback');
});

Route::view('/', 'site.home')->name('home');
Route::view('/home', 'site.home');
Route::view('/our-partners', 'site.detail', ['title' => 'Our partners'])->name('our-partners');
Route::view('/in-kind-donation', 'site.detail', ['title' => 'In-kind donation', 'instrumentOffer' => true])
    ->name('in-kind-donation');

Route::view('/{retired}', 'errors.404', status: 404)->whereIn('retired', [
    'our-story', 'our-objectives', 'our-milestones', 'our-services', 'join-us', 'faqs',
    'newsletter', 'media', 'donate', 'donation-form', 'events',
]);
Route::view('/v2/{legacy?}', 'errors.404', status: 404)->where('legacy', '.*');

foreach ([
    'book-us' => 'Book Us',
    'programmes' => 'Programmes',
    'concerts' => 'Concerts',
    'about' => 'About',
    'the-band-lab-japan' => 'The Band Lab Japan',
    'support-us' => 'Support Us',
    'contact' => 'Contact',
    'policies' => 'Policies',
] as $screen => $title) {
    Route::view('/'.$screen, 'site.editorial.layout', compact('screen', 'title'))->name('editorial.'.$screen);
}

Route::get('/shop', [EditorialShopController::class, 'index'])->name('shop.index');
Route::get('/shop/products/{slug}', [EditorialShopController::class, 'product'])->name('shop.product');
Route::post('/shop/products/{slug}', [EditorialShopController::class, 'add'])->name('shop.add')->block();
Route::get('/shop/cart', [EditorialShopController::class, 'cart'])->name('shop.cart');
Route::post('/shop/cart', [EditorialShopController::class, 'update'])->name('shop.update')->block();
Route::get('/shop/checkout', [EditorialShopController::class, 'checkout'])->name('shop.checkout');
Route::post('/shop/checkout', [EditorialShopController::class, 'placeOrder'])->name('shop.order')->block();
Route::get('/shop/order-confirmed', [EditorialShopController::class, 'confirmed'])->name('shop.confirmed');

Route::get('/sibocfest', function () {
    $item = EditorialItem::where('published', true)->where('slug', 'sibocfest-2026')->firstOrFail();

    return view('site.editorial.layout', ['item' => $item, 'screen' => 'item', 'title' => $item->title]);
})->name('editorial.sibocfest');

Route::get('/performances/{slug}', function (string $slug) {
    abort_if(in_array($slug, EditorialItem::RESERVED_PERFORMANCE_SLUGS, true), 404);
    $item = EditorialItem::where('published', true)->where('slug', $slug)->first();
    if (!$item) {
        $id = \Illuminate\Support\Facades\DB::table('content_aliases')->where(['kind' => 'performance', 'slug' => $slug])->value('record_id');
        $item = $id ? EditorialItem::where('published', true)->find($id) : null;
        if ($item) {
            return redirect()->to($item->publicUrl(), 301);
        }

        $redirect = Redirect::query()->where('source_path', '/performances/'.$slug)->where('is_active', true)->first();
        if ($redirect) {
            return redirect($redirect->destination_path, $redirect->status_code);
        }

        abort(404);
    }

    if ($item->custom_url) {
        return redirect()->to($item->custom_url, 301);
    }

    return view('site.editorial.layout', ['item' => $item, 'screen' => 'item', 'title' => $item->title]);
})->name('performance');

Route::get('/sitemap.xml', function () {
    $base = (string) config('editorial.canonical_base', 'https://thebandlab.com');
    $pages = SitePage::query()->where('published', true)->get()->keyBy('slug');
    $urls = [];

    foreach ([
        'home' => '/',
        'book-us' => '/book-us',
        'programmes' => '/programmes',
        'concerts' => '/concerts',
        'about' => '/about',
        'the-band-lab-japan' => '/the-band-lab-japan',
        'support-us' => '/support-us',
        'policies' => '/policies',
        'contact' => '/contact',
    ] as $slug => $path) {
        $urls[] = [
            'loc' => $base.$path,
            'lastmod' => $pages->get($slug)?->updated_at?->toAtomString(),
        ];
    }

    if (config('editorial.shop_enabled')) {
        $urls[] = ['loc' => $base.'/shop', 'lastmod' => null];
    }

    foreach (EditorialItem::query()->where('published', true)->whereNull('custom_url')->orderBy('position')->get() as $item) {
        $path = parse_url($item->publicUrl(), PHP_URL_PATH) ?: '/performances/'.$item->slug;
        $urls[] = [
            'loc' => $base.$path,
            'lastmod' => $item->updated_at?->toAtomString(),
        ];
    }

    $xml = view('site.partials.sitemap', compact('urls'))->render();

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

Route::fallback(function () {
    $path = '/'.ltrim(request()->path(), '/');
    $redirect = Redirect::query()->where('source_path', $path)->where('is_active', true)->first();

    return $redirect
        ? redirect($redirect->destination_path, $redirect->status_code)
        : response()->view('errors.404', status: 404);
});
