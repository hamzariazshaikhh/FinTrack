<?php

declare(strict_types=1);

namespace FinTrack\Repositories;

use FinTrack\Models\Category;
use PDO;

final class CategoryRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findById(int $id, int $userId): ?Category
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM categories WHERE id = :id AND user_id = :user_id LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $row = $stmt->fetch();

        return $row === false ? null : Category::fromRow($row);
    }

    public function findByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM categories WHERE user_id = :user_id ORDER BY type ASC, name ASC'
        );
        $stmt->execute(['user_id' => $userId]);

        return array_map(static fn (array $row) => Category::fromRow($row), $stmt->fetchAll());
    }

    public function create(int $userId, string $name, string $type): ?Category
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO categories (user_id, name, type) VALUES (:user_id, :name, :type)'
        );
        $stmt->execute(['user_id' => $userId, 'name' => $name, 'type' => $type]);

        $id = (int) $this->pdo->lastInsertId();

        $stmt = $this->pdo->prepare(
            'SELECT * FROM categories WHERE id = :id AND user_id = :user_id'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $row = $stmt->fetch();

        return $row === false ? null : Category::fromRow($row);
    }
}
