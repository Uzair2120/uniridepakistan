<?php

namespace App\Enums;

enum RideStatus: string
{
    case Open = 'open';
    case Full = 'full';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::Full => 'Full',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }
}
