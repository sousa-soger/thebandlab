<?php

use App\Http\Controllers\Admin\ContentWorkspaceController as Workspace;
use Illuminate\Support\Facades\Route;

Route::redirect('/editorial-items', '/admin/site-images');
Route::prefix('site-images')->name('workspace.')->controller(Workspace::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/media/{file}', 'media')->where('file','[a-zA-Z0-9_-]+\\.(?:jpe?g|png|webp)')->name('media');
    Route::post('/upload', 'upload')->name('upload');
    Route::post('/order/{collection}', 'order')->name('order');
    Route::get('/order/{collection}/preview', 'orderPreview')->name('orderPreview');
    Route::get('/{kind}/{id}/edit', 'edit')->name('edit');
    Route::post('/{kind}/{id}/save', 'save')->name('save')->block();
    Route::get('/{kind}/{id}/preview', 'preview')->name('preview');
});
