<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopProduct extends Model
{
    protected $fillable = ['title','slug','category','description','badge','subtitle','position','price_cents','sizes','sections','image','alt'];
    protected $casts = ['sizes' => 'array', 'sections' => 'array', 'draft' => 'array', 'published' => 'boolean'];

    public function storefront(): array
    {
        return $this->only(['id','title','slug','category','description','image','alt','sizes','sections','badge','subtitle']) + [
            'name' => $this->title, 'status' => $this->category, 'price' => $this->price_cents,
            'displayPrice' => 'RM'.number_format($this->price_cents / 100, 2),
        ];
    }

}
