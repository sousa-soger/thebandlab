<?php

namespace App\Providers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if ($publicPath = config('app.public_path') ?: env('APP_PUBLIC_PATH')) {
            $this->app->usePublicPath(rtrim((string) $publicPath, '/\\'));
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (parse_url(config('app.url'), PHP_URL_SCHEME) === 'https') {
            URL::forceScheme('https');
        }

        \Illuminate\Support\Facades\View::composer(['site.home', 'site.editorial.layout'], function ($view) {
            $view->with('siteImages', request()->attributes->get('previewImages') ?? \App\Models\SiteImage::whereNotNull('image')->get()->keyBy('slot'));
        });
        \Illuminate\Support\Facades\View::composer(['site.home', 'site.editorial.concerts'], function ($view) {
            $items = request()->attributes->get('previewItems') ?? \App\Models\EditorialItem::where('published', true)->orderBy('position')->orderBy('id')->get();
            $view->with([
                'gallery' => $items->where('gallery', true)->sortBy('gallery_position')->values(),
                'upcoming' => $items->where('listing', 'upcoming'),
                'past' => $items->where('listing', 'past'),
            ]);
        });

        $format = (int) env('FRONTEND_FORMAT', 1);

        if (! in_array($format, [1, 2, 3], true)) {
            Log::warning('Invalid FRONTEND_FORMAT. Falling back to format 1.', ['provided' => $format]);
        }
    }
}
