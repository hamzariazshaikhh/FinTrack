<?php

declare(strict_types=1);

namespace FinTrack\Services;

use FinTrack\Core\Session;
use FinTrack\Models\User;
use FinTrack\Repositories\UserRepository;
use RuntimeException;

final class AuthService
{
    public function __construct(private UserRepository $users)
    {
    }

    public function register(string $name, string $email, string $password): User
    {
        if ($this->users->findByEmail($email) !== null) {
            throw new RuntimeException('That email is already registered.');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $user = $this->users->create($name, $email, $hash);

        if ($user === null) {
            throw new RuntimeException('Could not create the account.');
        }

        return $user;
    }

    public function login(string $email, string $password): User
    {
        $user = $this->users->findByEmail($email);

        if ($user === null || !password_verify($password, $user->passwordHash)) {
            throw new RuntimeException('Invalid email or password.');
        }

        Session::regenerate();
        Session::set('user_id', $user->id);
        Session::set('user_name', $user->name);


        return $user;
    }

    public function logout(): void
    {
        Session::destroy();
    }

    public function currentUser(): ?User
    {
        $id = Session::get('user_id');

        if ($id === null) {
            return null;
        }

        return $this->users->findById((int) $id);
    }

   public function updateProfile(int $id, string $name, string $email): void
{
    $this->users->updateProfile($id, $name, $email);
    Session::set('user_name', $name);
}


    public function updatePassword(int $id, string $newPassword): void
    {
        $this->users->updatePassword($id, password_hash($newPassword, PASSWORD_DEFAULT));
    }
}
