<?php

declare(strict_types=1);

namespace FinTrack\Models;

final class Category
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $userId,
        public readonly string $name,
        public readonly string $type,
        public readonly string $createdAt,
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            userId: (int) $row['user_id'],
            name: (string) $row['name'],
            type: (string) $row['type'],
            createdAt: (string) $row['created_at'],
        );
    }
}
