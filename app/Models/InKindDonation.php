<?php

namespace App\Models;

use App\Models\Concerns\LogsChanges;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InKindDonation extends Model
{
    use HasFactory, LogsChanges, SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['consent_at' => 'datetime'];
    }
}
