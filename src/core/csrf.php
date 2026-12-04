<?php

declare(strict_types=1);

namespace FinTrack\Core;

use RuntimeException;

final class Csrf
{
    private const KEY = '_csrf_token';

    public static function token(): string
    {
        if (!isset($_SESSION[self::KEY])) {
            $_SESSION[self::KEY] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::KEY];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="' . self::KEY . '" value="'
            . htmlspecialchars(self::token(), ENT_QUOTES) . '">';
    }

    public static function validate(?string $token): void
    {
        $expected = $_SESSION[self::KEY] ?? null;

        if ($expected === null || $token === null || !hash_equals($expected, $token)) {
            throw new RuntimeException('Invalid CSRF token. Please reload the page and try again.');
        }
    }
}
