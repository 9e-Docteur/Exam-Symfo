<?php

namespace App\Enum;

enum Carburant: string
{
    case Essence95 = 'essence95';
    case Essence98 = 'essence98';
    case Diesel = 'diesel';
    case Electrique = 'electrique';
    case Hybride = 'hybride';

    public function label(): string
    {
        return match ($this) {
            self::Essence95 => 'Essence 95',
            self::Essence98 => 'Essence 98',
            self::Diesel => 'Diesel',
            self::Electrique => 'Électrique',
            self::Hybride => 'Hybride',
        };
    }
}