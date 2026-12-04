<?php

declare(strict_types=1);

namespace FinTrack\Repositories;

use FinTrack\Models\Account;
use PDO;

final class AccountRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findById(int $id, int $userId): ?Account
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM accounts WHERE id = :id AND user_id = :user_id LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $row = $stmt->fetch();

        return $row === false ? null : Account::fromRow($row);
    }

    public function findByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM accounts WHERE user_id = :user_id ORDER BY name ASC'
        );
        $stmt->execute(['user_id' => $userId]);

        return array_map(static fn (array $row) => Account::fromRow($row), $stmt->fetchAll());
    }

    public function create(int $userId, string $name, string $type): ?Account
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO accounts (user_id, name, type) VALUES (:user_id, :name, :type)'
        );
        $stmt->execute(['user_id' => $userId, 'name' => $name, 'type' => $type]);

        return $this->findById((int) $this->pdo->lastInsertId(), $userId);
    }

    public function updateBalance(int $id, string $balance): void
    {
        $stmt = $this->pdo->prepare('UPDATE accounts SET balance = :balance WHERE id = :id');
        $stmt->execute(['balance' => $balance, 'id' => $id]);
    }
}
