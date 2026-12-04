<?php

declare(strict_types=1);

namespace FinTrack\Controllers;

use FinTrack\Core\Controller;
use FinTrack\Core\Csrf;
use FinTrack\Core\View;
use FinTrack\Services\AuthService;
use FinTrack\Support\Validator;
use RuntimeException;

final class AuthController extends Controller
{
    public function __construct(private AuthService $auth)
    {
    }

    public function showRegister(): string
    {
        return View::renderWithLayout('auth/register', [
            'errors' => [],
            'old'    => [],
        ]);
    }

    public function register(): string
    {
        Csrf::validate($_POST['_csrf_token'] ?? null);

        $data = [
            'name'     => (string) ($_POST['name'] ?? ''),
            'email'    => trim((string) ($_POST['email'] ?? '')),
            'password' => (string) ($_POST['password'] ?? ''),
        ];

        $errors = Validator::validateRegistration($data);

        if ($errors !== []) {
            return View::renderWithLayout('auth/register', [
                'errors' => $errors,
                'old'    => ['name' => $data['name'], 'email' => $data['email']],
            ]);
        }

        try {
            $this->auth->register($data['name'], $data['email'], $data['password']);
        } catch (RuntimeException $e) {
            return View::renderWithLayout('auth/register', [
                'errors' => ['email' => $e->getMessage()],
                'old'    => ['name' => $data['name'], 'email' => $data['email']],
            ]);
        }

        return $this->redirect('/login');
    }

    public function showLogin(): string
    {
        return View::renderWithLayout('auth/login', [
            'errors' => [],
            'old'    => [],
        ]);
    }

    public function login(): string
    {
        Csrf::validate($_POST['_csrf_token'] ?? null);

        $data = [
            'email'    => trim((string) ($_POST['email'] ?? '')),
            'password' => (string) ($_POST['password'] ?? ''),
        ];

        $errors = Validator::validateLogin($data);

        if ($errors !== []) {
            return View::renderWithLayout('auth/login', [
                'errors' => $errors,
                'old'    => ['email' => $data['email']],
            ]);
        }

        try {
            $this->auth->login($data['email'], $data['password']);
        } catch (RuntimeException $e) {
            return View::renderWithLayout('auth/login', [
                'errors' => ['email' => $e->getMessage()],
                'old'    => ['email' => $data['email']],
            ]);
        }

        return $this->redirect('/dashboard');
    }

    public function logout(): string
    {
        Csrf::validate($_POST['_csrf_token'] ?? null);

        $this->auth->logout();

        return $this->redirect('/login');
    }
}
