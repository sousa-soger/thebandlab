<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteImage extends Model
{
    protected $casts = ['draft' => 'array'];

    protected $fillable = ['image', 'alt'];
}
