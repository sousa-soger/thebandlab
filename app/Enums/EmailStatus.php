<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum EmailStatus: string implements HasColor, HasLabel
{
    case Queued = 'queued';
    case Sent = 'sent';
    case Failed = 'failed';
    case Logged = 'logged';
    case Simulated = 'simulated';

    public function getLabel(): string
    {
        return $this === self::Logged ? 'Logged only' : $this->name;
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Sent => 'success',
            self::Queued => 'warning',
            self::Failed => 'danger',
            self::Logged, self::Simulated => 'gray',
        };
    }
}
