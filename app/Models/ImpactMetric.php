<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImpactMetric extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function formattedValue(): string
    {
        return ($this->prefix ?? '')
            .number_format((float) $this->value, $this->decimal_places)
            .($this->suffix ?? '');
    }
}
