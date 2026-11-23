<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait ResolvesMediaUrl
{
    public function mediaUrl(string $attribute = 'image_url'): ?string
    {
        $value = $this->getAttribute($attribute);

        if (! $value || Str::startsWith($value, ['http://', 'https://', '//', 'data:', '/'])) {
            return $value;
        }

        return Storage::disk('public')->url($value);
    }
}
