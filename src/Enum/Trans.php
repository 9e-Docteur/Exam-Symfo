<?php

namespace App\Enum;

enum Trans: string
{
    case auto = 'auto';
    case manuelle = 'manuelle';

    public function label(): string
    {
        return match ($this) {
            self::auto => 'Automatique',
            self::manuelle => 'Manuelle',
        };
    }
}
