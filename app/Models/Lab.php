<?php

namespace App\Models;

use App\Enums\LabCode;
use App\Models\Concerns\LogsChanges;
use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lab extends Model
{
    use HasFactory, LogsChanges, ResolvesMediaUrl;

    protected $fillable = [
        'code', 'name', 'slug', 'tagline', 'summary', 'accent', 'accent_dark',
        'image_url', 'display_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'code' => LabCode::class,
            'is_active' => 'boolean',
        ];
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class);
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }

    public function partners(): BelongsToMany
    {
        return $this->belongsToMany(Partner::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
