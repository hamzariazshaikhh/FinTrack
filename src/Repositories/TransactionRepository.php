<?php

declare(strict_types=1);

namespace FinTrack\Repositories;

use FinTrack\Models\Transaction;
use PDO;

final class TransactionRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findById(int $id, int $userId): ?Transaction
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM transactions WHERE id = :id AND user_id = :user_id LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $row = $stmt->fetch();

        return $row === false ? null : Transaction::fromRow($row);
    }

    public function findByUser(int $userId, int $limit = 50): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM transactions WHERE user_id = :user_id
             ORDER BY transaction_date DESC, id DESC LIMIT :limit'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return array_map(static fn (array $row) => Transaction::fromRow($row), $stmt->fetchAll());
    }

    public function create(
        int $userId,
        int $accountId,
        ?int $categoryId,
        string $type,
        string $amount,
        ?string $description,
        string $transactionDate
    ): ?Transaction {
        $stmt = $this->pdo->prepare(
            'INSERT INTO transactions
                (user_id, account_id, category_id, type, amount, description, transaction_date)
             VALUES
                (:user_id, :account_id, :category_id, :type, :amount, :description, :transaction_date)'
        );

        $stmt->execute([
            'user_id'          => $userId,
            'account_id'       => $accountId,
            'category_id'      => $categoryId,
            'type'             => $type,
            'amount'           => $amount,
            'description'      => $description,
            'transaction_date' => $transactionDate,
        ]);

        return $this->findById((int) $this->pdo->lastInsertId(), $userId);
    }

    public function markVoided(int $id): void
    {
        $stmt = $this->pdo->prepare('UPDATE transactions SET is_voided = 1 WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
