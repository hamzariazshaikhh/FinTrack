<?php

declare(strict_types=1);

namespace FinTrack\Controllers;

use FinTrack\Core\Controller;
use FinTrack\Core\Csrf;
use FinTrack\Core\View;
use FinTrack\Models\User;
use FinTrack\Services\AuthService;
use FinTrack\Services\CategoryService;
use FinTrack\Support\Validator;
use RuntimeException;

final class CategoryController extends Controller
{
    public function __construct(
        private AuthService $auth,
        private CategoryService $categories,
    ) {
    }

    public function index(): string
    {
        $user = $this->requireUser();

        return View::renderWithLayout('categories/index', [
            'user'       => $user,
            'categories' => $this->categories->list($user->id),
            'errors'     => [],
            'old'        => [],
        ]);
    }

    public function store(): string
    {
        Csrf::validate($_POST['_csrf_token'] ?? null);

        $user = $this->requireUser();

        $name = trim((string) ($_POST['name'] ?? ''));
        $type = (string) ($_POST['type'] ?? 'expense');

        $errors = Validator::validateCategory($name, $type);

        if ($errors !== []) {
            return View::renderWithLayout('categories/index', [
                'user'       => $user,
                'categories' => $this->categories->list($user->id),
                'errors'     => $errors,
                'old'        => ['name' => $name, 'type' => $type],
            ]);
        }

        try {
            $this->categories->create($user->id, $name, $type);
        } catch (RuntimeException $e) {
            return View::renderWithLayout('categories/index', [
                'user'       => $user,
                'categories' => $this->categories->list($user->id),
                'errors'     => ['name' => $e->getMessage()],
                'old'        => ['name' => $name, 'type' => $type],
            ]);
        }

        return $this->redirect('/categories');
    }

    private function requireUser(): User
    {
        $user = $this->auth->currentUser();

        if ($user === null) {
            header('Location: /login');
            exit;
        }

        return $user;
    }
}
