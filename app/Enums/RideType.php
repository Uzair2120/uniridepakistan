<?php

namespace App\Enums;

enum RideType: string
{
    case Local = 'local';
    case Intercity = 'intercity';

    public function label(): string
    {
        return match ($this) {
            self::Local => 'Local',
            self::Intercity => 'Intercity',
        };
    }
}
