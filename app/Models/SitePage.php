<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitePage extends Model
{
    protected $fillable = [
        'title',
        'meta_title',
        'meta_description',
        'og_image',
        'content',
    ];

    protected $casts = [
        'content' => 'array',
        'draft' => 'array',
        'published' => 'boolean',
    ];

    public static function forSlug(string $slug): ?self
    {
        $preview = request()?->attributes->get('previewPage');
        if ($preview instanceof self && $preview->slug === $slug) {
            return $preview;
        }

        return static::query()->where('slug', $slug)->where('published', true)->first();
    }
}
