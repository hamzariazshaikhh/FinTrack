<?php

declare(strict_types=1);

namespace FinTrack\Models;

final class Transfer
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $userId,
        public readonly int $fromAccountId,
        public readonly int $toAccountId,
        public readonly string $amount,
        public readonly ?string $description,
        public readonly string $transferDate,
        public readonly bool $isVoided,
        public readonly string $createdAt,
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            userId: (int) $row['user_id'],
            fromAccountId: (int) $row['from_account_id'],
            toAccountId: (int) $row['to_account_id'],
            amount: (string) $row['amount'],
            description: $row['description'] !== null ? (string) $row['description'] : null,
            transferDate: (string) $row['transfer_date'],
            isVoided: (bool) $row['is_voided'],
            createdAt: (string) $row['created_at'],
        );
    }
}
