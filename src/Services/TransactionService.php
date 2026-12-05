<?php

declare(strict_types=1);

namespace FinTrack\Services;

use FinTrack\Models\Transaction;
use FinTrack\Repositories\AccountRepository;
use FinTrack\Repositories\CategoryRepository;
use FinTrack\Repositories\TransactionRepository;
use FinTrack\Support\Money;
use PDO;
use RuntimeException;
use Throwable;

final class TransactionService
{
    public function __construct(
        private TransactionRepository $transactions,
        private AccountRepository $accounts,
        private CategoryRepository $categories,
        private PDO $pdo,
    ) {
    }

    public function create(
        int $userId,
        int $accountId,
        ?int $categoryId,
        string $type,
        string $amount,
        ?string $description,
        string $transactionDate
    ): Transaction {
        if (!Money::isPositive($amount)) {
            throw new RuntimeException('Amount must be greater than zero.');
        }

        $account = $this->accounts->findById($accountId, $userId);
        if ($account === null) {
            throw new RuntimeException('Account not found.');
        }

        if ($categoryId !== null) {
            $category = $this->categories->findById($categoryId, $userId);
            if ($category === null) {
                throw new RuntimeException('Category not found.');
            }
            if ($category->type !== $type) {
                throw new RuntimeException('Category type does not match transaction type.');
            }
        }

        $this->pdo->beginTransaction();

        try {
            $transaction = $this->transactions->create(
                $userId,
                $accountId,
                $categoryId,
                $type,
                $amount,
                $description,
                $transactionDate
            );

            if ($transaction === null) {
                throw new RuntimeException('Could not create the transaction.');
            }

            $newBalance = $type === 'income'
                ? Money::add($account->balance, $amount)
                : Money::subtract($account->balance, $amount);

            $this->accounts->updateBalance($accountId, $newBalance);

            $this->pdo->commit();

            return $transaction;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function void(int $userId, int $id): void
    {
        $transaction = $this->transactions->findById($id, $userId);
        if ($transaction === null) {
            throw new RuntimeException('Transaction not found.');
        }
        if ($transaction->isVoided) {
            throw new RuntimeException('Transaction is already voided.');
        }

        $account = $this->accounts->findById($transaction->accountId, $userId);
        if ($account === null) {
            throw new RuntimeException('Account not found.');
        }

        $this->pdo->beginTransaction();

        try {
            $this->transactions->markVoided($id);

            $newBalance = $transaction->type === 'income'
                ? Money::subtract($account->balance, $transaction->amount)
                : Money::add($account->balance, $transaction->amount);

            $this->accounts->updateBalance($transaction->accountId, $newBalance);

            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function list(int $userId): array
    {
        return $this->transactions->findByUser($userId);
    }

    public function sumByType(int $userId, string $type): string
    {
        return $this->transactions->sumByType($userId, $type);
    }


    public function monthlyTotals(int $userId, int $months = 6): array
    {
        return $this->transactions->monthlyTotals($userId, $months);
    }

    public function expenseByCategory(int $userId): array
    {
        return $this->transactions->expenseByCategory($userId);
    }






}
