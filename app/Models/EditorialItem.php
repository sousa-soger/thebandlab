<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EditorialItem extends Model
{
    protected $fillable = ['title', 'slug', 'gallery', 'listing', 'category', 'position', 'gallery_position', 'subtitle', 'description', 'sub_description', 'price', 'image', 'template', 'sections'];

    protected $casts = ['gallery' => 'boolean', 'sections' => 'array'];

    public function publicUrl(): string
    {
        return $this->slug === 'sibocfest-2026' ? route('editorial.sibocfest') : route('performance', $this->slug);
    }
}
