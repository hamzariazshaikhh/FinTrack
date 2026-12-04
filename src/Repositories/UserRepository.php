<?php

declare(strict_types=1);

namespace FinTrack\Repositories;

use FinTrack\Models\User;
use PDO;

final class UserRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : User::fromRow($row);
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row === false ? null : User::fromRow($row);
    }

    public function create(string $name, string $email, string $passwordHash): ?User
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :hash)'
        );

        $stmt->execute([
            'name'  => $name,
            'email' => $email,
            'hash'  => $passwordHash,
        ]);

        return $this->findById((int) $this->pdo->lastInsertId());
    }

    public function updateProfile(int $id, string $name, string $email): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE users SET name = :name, email = :email WHERE id = :id'
        );

        $stmt->execute([
            'name'  => $name,
            'email' => $email,
            'id'    => $id,
        ]);
    }

    public function updatePassword(int $id, string $passwordHash): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE users SET password_hash = :hash WHERE id = :id'
        );

        $stmt->execute([
            'hash' => $passwordHash,
            'id'   => $id,
        ]);
    }
}
