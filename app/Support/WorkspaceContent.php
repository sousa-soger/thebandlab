<?php

namespace App\Support;

use App\Models\EditorialItem;
use App\Models\ShopProduct;
use App\Models\SiteImage;
use App\Models\SitePage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class WorkspaceContent
{
    public const COLLECTIONS = ['gallery','upcoming','past','shop','images','pages'];

    public static function model(string $kind): string
    {
        return match ($kind) {
            'performance' => EditorialItem::class, 'product' => ShopProduct::class,
            'image' => SiteImage::class, 'page' => SitePage::class, default => abort(404),
        };
    }

    public static function working(Model $record): Model
    {
        return (clone $record)->fill($record->draft ?? []);
    }

    public static function collection(string $collection, bool $drafts = true): Collection
    {
        abort_unless(in_array($collection, self::COLLECTIONS, true), 404);
        $model = match ($collection) {
            'shop' => ShopProduct::class, 'images' => SiteImage::class, 'pages' => SitePage::class, default => EditorialItem::class,
        };
        $query = $model::orderBy('id');
        if ($collection === 'images') $query->where('slot', 'not like', 'shop-%');
        $rows = $drafts ? $query->get()->map(self::working(...)) : $query->where('published', true)->get();
        return match ($collection) {
            'gallery' => $rows->where('gallery', true)->sortBy('gallery_position')->values(),
            'shop' => $rows->sortBy('position')->values(),
            'images' => $rows->sortBy('label', SORT_NATURAL)->values(),
            'pages' => $rows->values(),
            default => $rows->where('listing', $collection)->sortBy('position')->values(),
        };
    }

    public static function ordered(Collection $rows, array $ids): Collection
    {
        $rank = array_flip($ids);
        return $rows->sortBy(fn ($row) => $rank[$row->id] ?? PHP_INT_MAX)->values();
    }

    public static function listingPreview(string $collection, Collection $rows)
    {
        if ($collection === 'shop') {
            return view('site.editorial.layout', ['screen' => 'shop', 'title' => 'Shop', 'products' => $rows, 'cartCount' => 0]);
        }
        $items = EditorialItem::where('published', true)->orderBy('position')->orderBy('id')->get()->keyBy('id');
        foreach ($rows as $row) {
            $items->put($row->id, $row);
        }
        request()->attributes->set('previewItems', $items->sortBy('position')->values());
        return $collection === 'gallery' ? view('site.home') : view('site.editorial.layout', ['screen' => 'concerts', 'title' => 'Concerts']);
    }
}
