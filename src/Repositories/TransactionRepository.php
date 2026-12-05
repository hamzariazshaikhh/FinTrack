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


    public function monthlyTotals(int $userId, int $months = 6): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT DATE_FORMAT(transaction_date, \'%Y-%m\') AS month,
                    SUM(CASE WHEN type = \'income\' THEN amount ELSE 0 END) AS income,
                    SUM(CASE WHEN type = \'expense\' THEN amount ELSE 0 END) AS expense
             FROM transactions
             WHERE user_id = :user_id
               AND is_voided = 0
               AND transaction_date >= DATE_SUB(CURDATE(), INTERVAL ' . (int) $months . ' MONTH)
             GROUP BY month
             ORDER BY month ASC'
        );
        $stmt->execute(['user_id' => $userId]);

        return array_map(static fn (array $row) => [
            'month'   => (string) $row['month'],
            'income'  => (string) $row['income'],
            'expense' => (string) $row['expense'],
        ], $stmt->fetchAll());
    }

    public function expenseByCategory(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT COALESCE(c.name, \'Uncategorized\') AS category,
                    SUM(t.amount) AS total
             FROM transactions t
             LEFT JOIN categories c ON c.id = t.category_id
             WHERE t.user_id = :user_id
               AND t.type = \'expense\'
               AND t.is_voided = 0
             GROUP BY c.id, c.name
             ORDER BY total DESC'
        );
        $stmt->execute(['user_id' => $userId]);

        return array_map(static fn (array $row) => [
            'category' => (string) $row['category'],
            'total'    => (string) $row['total'],
        ], $stmt->fetchAll());
    }






    public function sumByType(int $userId, string $type): string
    {
        $stmt = $this->pdo->prepare(
            'SELECT COALESCE(SUM(amount), 0) FROM transactions
             WHERE user_id = :user_id AND type = :type AND is_voided = 0'
        );
        $stmt->execute(['user_id' => $userId, 'type' => $type]);
        $value = $stmt->fetchColumn();

        return (string) $value;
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
