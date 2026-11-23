<?php

namespace App\Models;

use App\Enums\LabCode;
use App\Models\Concerns\LogsChanges;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lab extends Model
{
    use HasFactory, LogsChanges;

    protected $fillable = [
        'code', 'name', 'slug', 'display_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'code' => LabCode::class,
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
