<?php

declare(strict_types=1);

namespace FinTrack\Support;

use RuntimeException;

final class Money
{
    public static function add(string $left, string $right): string
    {
        self::guard();

        return bcadd($left, $right, 2);
    }

    public static function subtract(string $left, string $right): string
    {
        self::guard();

        return bcsub($left, $right, 2);
    }

    public static function isPositive(string $amount): bool
    {
        self::guard();

        return bccomp($amount, '0', 2) > 0;
    }

    private static function guard(): void
    {
        if (!function_exists('bcadd')) {
            throw new RuntimeException('The bcmath PHP extension is required for money calculations.');
        }
    }


        public static function compare(string $left, string $right): int
    {
        self::guard();

        return bccomp($left, $right, 2);
    }

}
