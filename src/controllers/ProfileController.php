<?php

declare(strict_types=1);

namespace FinTrack\Controllers;

use FinTrack\Core\Controller;
use FinTrack\Core\Csrf;
use FinTrack\Core\View;
use FinTrack\Models\User;
use FinTrack\Services\AuthService;
use FinTrack\Support\Validator;

final class ProfileController extends Controller
{
    public function __construct(private AuthService $auth)
    {
    }

    public function show(): string
    {
        $user = $this->requireUser();

        return View::renderWithLayout('profile', [
            'user'   => $user,
            'errors' => [],
            'old'    => [],
        ]);
    }

    public function update(): string
    {
        Csrf::validate($_POST['_csrf_token'] ?? null);

        $user = $this->requireUser();

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));

        $errors = Validator::validateProfile($name, $email);

        if ($errors !== []) {
            return View::renderWithLayout('profile', [
                'user'   => $user,
                'errors' => $errors,
                'old'    => ['name' => $name, 'email' => $email],
            ]);
        }

        $this->auth->updateProfile($user->id, $name, $email);

        return $this->redirect('/profile');
    }

    public function updatePassword(): string
    {
        Csrf::validate($_POST['_csrf_token'] ?? null);

        $user = $this->requireUser();

        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        $errors = Validator::validatePasswordChange($current, $new, $confirm, $user->passwordHash);

        if ($errors !== []) {
            return View::renderWithLayout('profile', [
                'user'   => $user,
                'errors' => $errors,
                'old'    => [],
            ]);
        }

        $this->auth->updatePassword($user->id, $new);

        return $this->redirect('/profile');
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
