<?php

namespace App\Support;

use App\Models\EditorialItem;
use App\Models\SitePage;
use Illuminate\Support\Str;

class Seo
{
    /**
     * @return array{
     *   title: string,
     *   description: string,
     *   canonical: string,
     *   og_image: string,
     *   og_type: string,
     *   robots: ?string,
     *   json_ld: array<int, array<string, mixed>>
     * }
     */
    public static function resolve(?string $screen = null, ?string $fallbackTitle = null, ?EditorialItem $item = null, ?array $product = null): array
    {
        $base = (string) config('editorial.canonical_base', 'https://thebandlab.com');
        $requestPath = '/'.ltrim(request()?->path() ?? '/', '/');
        if ($requestPath === '//' || $requestPath === '/home') {
            $requestPath = '/';
        }

        $canonical = $base.($requestPath === '/' ? '/' : $requestPath);
        $defaultOg = self::absoluteAsset((string) config('editorial.default_og_image', 'assets/v2/gallery/acg-concert.jpg'), $base);
        $robots = null;

        if ($item) {
            $canonicalPath = $item->slug === 'sibocfest-2026' ? '/sibocfest' : '/performances/'.$item->slug;
            $canonical = $base.$canonicalPath;
            $title = $item->meta_title ?: ($item->title.' | The Band Lab');
            $description = $item->meta_description ?: Str::limit(trim(strip_tags((string) ($item->description ?: $item->subtitle ?: ''))), 155, '');
            $ogImage = $item->image ? self::absoluteAsset('storage/'.$item->image, $base) : $defaultOg;
            $breadcrumbs = [
                ['name' => 'Home', 'item' => $base.'/'],
                ['name' => 'Concerts', 'item' => $base.'/concerts'],
                ['name' => $item->title, 'item' => $canonical],
            ];
        } elseif ($product) {
            $canonical = $base.'/shop/products/'.$product['slug'];
            $title = ($product['name'] ?? $fallbackTitle ?? 'Product').' | The Band Lab';
            $description = Str::limit(trim(strip_tags((string) ($product['description'] ?? $product['subtitle'] ?? ''))), 155, '');
            $ogImage = ! empty($product['image']) ? self::absoluteAsset('storage/'.$product['image'], $base) : $defaultOg;
            $breadcrumbs = [
                ['name' => 'Home', 'item' => $base.'/'],
                ['name' => 'Shop', 'item' => $base.'/shop'],
                ['name' => $product['name'] ?? 'Product', 'item' => $canonical],
            ];
        } else {
            $slug = $screen ?: 'home';
            $page = SitePage::forSlug($slug);
            $pageTitle = $page?->title ?? $fallbackTitle ?? 'The Band Lab';
            $title = $page?->meta_title ?: ($slug === 'home' ? 'The Band Lab' : $pageTitle.' | The Band Lab');
            $description = $page?->meta_description ?: "Kuching's community orchestra and band since 2018: live music for galas, state functions and weddings, and wind, string and choir programmes in Sarawak.";
            $ogImage = $page?->og_image ? self::absoluteAsset('storage/'.$page->og_image, $base) : $defaultOg;
            $breadcrumbs = $slug === 'home'
                ? [['name' => 'Home', 'item' => $base.'/']]
                : [['name' => 'Home', 'item' => $base.'/'], ['name' => $pageTitle, 'item' => $canonical]];
        }

        if (! config('editorial.shop_enabled') && in_array($screen, ['shop', 'product', 'cart', 'checkout', 'confirmed'], true)) {
            $robots = 'noindex, nofollow';
        }

        $jsonLd = [
            self::organizationSchema($base),
            self::breadcrumbSchema($breadcrumbs),
        ];

        if ($item && $item->start_date) {
            $jsonLd[] = self::eventSchema($item, $description, $canonical, $ogImage, $base);
        }

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'og_image' => $ogImage,
            'og_type' => 'website',
            'robots' => $robots,
            'json_ld' => $jsonLd,
        ];
    }

    private static function absoluteAsset(string $path, string $base): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return $base.'/'.ltrim($path, '/');
    }

    private static function organizationSchema(string $base): array
    {
        $logo = self::absoluteAsset((string) config('editorial.org_logo', 'assets/v2/labbie.png'), $base);

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'The Band Lab',
            'alternateName' => 'The Band Lab Kuching',
            'legalName' => 'Persatuan Wind Orkestra Kuching',
            'url' => $base,
            'logo' => $logo,
            'foundingDate' => '2018-04-08',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Kuching',
                'addressRegion' => 'Sarawak',
                'addressCountry' => 'MY',
            ],
            'email' => 'contact@thebandlab.com',
            'sameAs' => [
                'https://instagram.com/thebandlabkch',
                'https://facebook.com/thebandlabkch',
            ],
        ];
    }

    /**
     * @param array<int, array{name: string, item: string}> $items
     */
    private static function breadcrumbSchema(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn (array $entry, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $entry['name'],
                'item' => $entry['item'],
            ])->all(),
        ];
    }

    private static function eventSchema(EditorialItem $item, string $description, string $canonical, string $ogImage, string $base): array
    {
        $address = [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Kuching',
            'addressRegion' => 'Sarawak',
            'addressCountry' => 'MY',
        ];
        if (str_contains((string) $item->venue_address, 'Interhill Place')) {
            $address['streetAddress'] = 'Interhill Place No. 1A';
            $address['postalCode'] = '93100';
        } elseif ($item->venue_address) {
            $address['streetAddress'] = $item->venue_address;
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $item->schema_type ?: 'MusicEvent',
            'name' => $item->title,
            'description' => $description,
            'startDate' => $item->start_date,
        ];

        if ($item->end_date) {
            $schema['endDate'] = $item->end_date;
        }
        if ($item->door_time) {
            $schema['doorTime'] = $item->door_time;
        }

        $schema += [
            'eventStatus' => 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'url' => $canonical,
            'image' => [$ogImage],
            'location' => [
                '@type' => 'Place',
                'name' => $item->venue_name ?: 'Kuching, Sarawak',
                'address' => $address,
            ],
            'organizer' => [
                '@type' => 'Organization',
                'name' => $item->organizer_name ?: 'The Band Lab',
                'url' => $item->organizer_url ?: $base,
            ],
            'performer' => [
                '@type' => 'MusicGroup',
                'name' => 'The Band Lab',
            ],
        ];

        if (is_array($item->ticket_offers) && $item->ticket_offers !== []) {
            $schema['offers'] = array_map(fn (array $offer): array => [
                '@type' => 'Offer',
                'name' => $offer['name'] ?? 'Ticket',
                'price' => (string) ($offer['price'] ?? '0'),
                'priceCurrency' => 'MYR',
                'url' => $offer['url'] ?? ($item->primary_cta_url ?: $canonical),
                'availability' => 'https://schema.org/'.($offer['availability'] ?? 'InStock'),
            ], $item->ticket_offers);
        } elseif ($item->is_accessible_for_free !== null) {
            $schema['isAccessibleForFree'] = (bool) $item->is_accessible_for_free;
        }

        return $schema;
    }
}
