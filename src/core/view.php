<?php

declare(strict_types=1);

namespace FinTrack\Core;

use RuntimeException;

final class View
{
    public static function renderWithLayout(string $view, array $data = []): string
    {
        $content = self::renderFile($view, $data);

        return self::renderFile('layout', ['content' => $content]);
    }

    private static function renderFile(string $view, array $data): string
    {
        $file = dirname(__DIR__, 2) . '/views/' . $view . '.php';

        if (!is_file($file)) {
            throw new RuntimeException('View not found: ' . $view);
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $file;

        return (string) ob_get_clean();
    }
}
