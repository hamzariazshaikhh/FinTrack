<?php

declare(strict_types=1);

namespace FinTrack\Repositories;

use FinTrack\Models\Transfer;
use PDO;

final class TransferRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findById(int $id, int $userId): ?Transfer
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM transfers WHERE id = :id AND user_id = :user_id LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $row = $stmt->fetch();

        return $row === false ? null : Transfer::fromRow($row);
    }

    public function findByUser(int $userId, int $limit = 50): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM transfers WHERE user_id = :user_id
             ORDER BY transfer_date DESC, id DESC LIMIT :limit'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return array_map(static fn (array $row) => Transfer::fromRow($row), $stmt->fetchAll());
    }

    public function create(
        int $userId,
        int $fromAccountId,
        int $toAccountId,
        string $amount,
        ?string $description,
        string $transferDate
    ): ?Transfer {
        $stmt = $this->pdo->prepare(
            'INSERT INTO transfers
                (user_id, from_account_id, to_account_id, amount, description, transfer_date)
             VALUES
                (:user_id, :from_account_id, :to_account_id, :amount, :description, :transfer_date)'
        );

        $stmt->execute([
            'user_id'         => $userId,
            'from_account_id' => $fromAccountId,
            'to_account_id'   => $toAccountId,
            'amount'          => $amount,
            'description'     => $description,
            'transfer_date'   => $transferDate,
        ]);

        return $this->findById((int) $this->pdo->lastInsertId(), $userId);
    }

    public function markVoided(int $id): void
    {
        $stmt = $this->pdo->prepare('UPDATE transfers SET is_voided = 1 WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
