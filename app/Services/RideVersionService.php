<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class RideVersionService
{
    public const VERSION_KEY = 'rides:version';

    public function currentVersion(): int
    {
        Cache::add(self::VERSION_KEY, 1);

        return (int) Cache::get(self::VERSION_KEY, 1);
    }

    public function bumpVersion(): int
    {
        Cache::add(self::VERSION_KEY, 1);

        return (int) Cache::increment(self::VERSION_KEY);
    }
}
