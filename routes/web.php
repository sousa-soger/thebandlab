<?php

use App\Http\Controllers\Admin\GoogleWorkspaceAuthController;
use App\Http\Controllers\EditorialShopController;
use App\Http\Controllers\SiteController;
use App\Models\Redirect;
use Illuminate\Support\Facades\Route;

Route::middleware([\App\Http\Middleware\EnsureAdminEnabled::class, 'guest'])->group(function (): void {
    Route::get('/admin/auth/google', [GoogleWorkspaceAuthController::class, 'redirect'])
        ->name('admin.auth.google.redirect');
    Route::get('/admin/auth/google/callback', [GoogleWorkspaceAuthController::class, 'callback'])
        ->name('admin.auth.google.callback');
});

Route::view('/', 'site.home')->name('home');
Route::view('/home', 'site.home');
Route::permanentRedirect('/v2', '/');
Route::permanentRedirect('/join-our-band', '/join-us');
Route::get('/v2/performances/{slug}', function (string $slug) {
    abort_unless(isset(config('v2events')[$slug]), 404);

    return redirect()->route('performance', ['slug' => $slug], 301);
});
Route::permanentRedirect('/v2/{slug}', '/{slug}');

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
    $item = \App\Models\EditorialItem::where('slug', 'sibocfest-2026')->firstOrFail();

    return view('site.editorial.layout', ['item' => $item, 'screen' => 'item', 'title' => $item->title]);
})->name('editorial.sibocfest');

Route::get('/performances/{slug}', function (string $slug) {
    $item = \App\Models\EditorialItem::where('slug', $slug)->first();
    if ($item) {
        return view('site.editorial.layout', ['item' => $item, 'screen' => 'item', 'title' => $item->title]);
    }

    $entry = config('v2events')[$slug] ?? abort(404);
    return view('site.detail', compact('slug', 'entry') + ['performance' => true]);
})->name('performance');

Route::get('/{slug}', function (string $slug) {
    $entry = config('v2')[$slug];
    return view('site.detail', compact('slug', 'entry'));
})->whereIn('slug', array_keys(config('v2')))->name('page');
Route::fallback(function () {
    $path = '/'.ltrim(request()->path(), '/');
    $redirect = Redirect::query()->where('source_path', $path)->where('is_active', true)->first();

    return $redirect
        ? redirect($redirect->destination_path, $redirect->status_code)
        : response()->view('errors.404', status: 404);
});
