<?php

declare(strict_types=1);

namespace FinTrack\Core;

abstract class Controller
{
    protected function redirect(string $path): string
    {
        header('Location: ' . $path);

        return '';
    }
}
