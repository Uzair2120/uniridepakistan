<?php

namespace App\Support;

class PhoneNormalizer
{
    public const REGEX = '/^(?:\+92|0)3\d{9}$/';

    /**
     * Normalize Pakistani mobile numbers (03XXXXXXXXX or +923XXXXXXXXX) to +923XXXXXXXXX.
     */
    public static function normalize(string $phone): string
    {
        $clean = preg_replace('/\s+/', '', trim($phone)) ?? '';

        if (str_starts_with($clean, '03')) {
            return '+92'.substr($clean, 1);
        }

        return $clean;
    }
}
