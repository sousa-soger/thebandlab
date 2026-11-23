<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EditorialItem extends Model
{
    public const RESERVED_PERFORMANCE_SLUGS = [
        'tapang-club', 'tiny-fest', 'gembiria', 'christmas-for-good', 'sspca', 'sifma-6', 'sibocfest-2026',
    ];

    protected $fillable = ['title', 'slug', 'gallery', 'listing', 'category', 'position', 'gallery_position', 'subtitle', 'description', 'sub_description', 'price', 'image', 'template', 'sections'];

    protected $casts = ['gallery' => 'boolean', 'sections' => 'array', 'draft' => 'array', 'published' => 'boolean'];

    public function publicUrl(): string
    {
        return $this->slug === 'sibocfest-2026' ? route('editorial.sibocfest') : route('performance', $this->slug);
    }
}
