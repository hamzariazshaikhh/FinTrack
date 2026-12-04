<?php

declare(strict_types=1);

namespace FinTrack\Controllers;

use FinTrack\Core\Controller;
use FinTrack\Core\View;
use FinTrack\Services\AuthService;

final class DashboardController extends Controller
{
    public function __construct(private AuthService $auth)
    {
    }

    public function index(): string
    {
        $user = $this->auth->currentUser();

        if ($user === null) {
            return $this->redirect('/login');
        }

        return View::renderWithLayout('dashboard', ['user' => $user]);
    }
}
