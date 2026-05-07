<?php

namespace App\Modules\Shared\Helpers;

class NumberHelper
{
    public static function format(float $value, int $decimals = 2): string
    {
        return number_format($value, $decimals, '.', ',');
    }

    public static function formatBengali(float $value, int $decimals = 2): string
    {
        $english = number_format($value, $decimals, '.', ',');
        $bengaliDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        $englishDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        return str_replace($englishDigits, $bengaliDigits, $english);
    }

    public static function toKg(float $value): string
    {
        return self::format($value) . ' kg';
    }

    public static function toTaka(float $value): string
    {
        return '৳ ' . self::format($value);
    }
}
