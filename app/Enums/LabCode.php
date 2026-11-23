<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum LabCode: string implements HasLabel
{
    case TBL = 'tbl';
    case TSL = 'tsl';
    case TVL = 'tvl';
    case TEL = 'tel';

    public function label(): string
    {
        return match ($this) {
            self::TBL => 'The Band Lab',
            self::TSL => 'The Strings Lab',
            self::TVL => 'The Voice Lab',
            self::TEL => 'The Event Lab',
        };
    }

    public function getLabel(): string
    {
        return strtoupper($this->value).' / '.$this->label();
    }
}
