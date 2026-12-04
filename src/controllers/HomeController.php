<?php

declare(strict_types=1);

namespace FinTrack\Controllers;

use FinTrack\Core\Controller;

final class HomeController extends Controller
{
    public function index(): string
    {
        return '<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>FinTrack</title>
    </head>
    <body>
        <h1>FinTrack</h1>
    </body>
</html>';
    }
}
