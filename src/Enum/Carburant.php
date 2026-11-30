<?php

namespace App\Enum;

enum Carburant: string
{
    case Essence95 = 'essence95';
    case Essence98 = 'essence98';
    case Diesel = 'diesel';
    case Electrique = 'electrique';
    case Hybride = 'hybride';
}