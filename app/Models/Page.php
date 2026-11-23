<?php

namespace App\Models;

use App\Enums\PublicationStatus;
use App\Models\Concerns\HasPublicationStatus;
use App\Models\Concerns\LogsChanges;
use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use HasFactory, HasPublicationStatus, LogsChanges, ResolvesMediaUrl, SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'status' => PublicationStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
