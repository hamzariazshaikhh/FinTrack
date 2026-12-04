<?php

declare(strict_types=1);

namespace FinTrack\Models;

final class Transaction
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $userId,
        public readonly int $accountId,
        public readonly ?int $categoryId,
        public readonly string $type,
        public readonly string $amount,
        public readonly ?string $description,
        public readonly string $transactionDate,
        public readonly bool $isVoided,
        public readonly string $createdAt,
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            userId: (int) $row['user_id'],
            accountId: (int) $row['account_id'],
            categoryId: isset($row['category_id']) ? (int) $row['category_id'] : null,
            type: (string) $row['type'],
            amount: (string) $row['amount'],
            description: $row['description'] !== null ? (string) $row['description'] : null,
            transactionDate: (string) $row['transaction_date'],
            isVoided: (bool) $row['is_voided'],
            createdAt: (string) $row['created_at'],
        );
    }
}
