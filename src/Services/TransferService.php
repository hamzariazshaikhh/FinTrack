<?php

declare(strict_types=1);

namespace FinTrack\Services;

use FinTrack\Models\Transfer;
use FinTrack\Repositories\AccountRepository;
use FinTrack\Repositories\TransferRepository;
use FinTrack\Support\Money;
use PDO;
use RuntimeException;
use Throwable;

final class TransferService
{
    public function __construct(
        private TransferRepository $transfers,
        private AccountRepository $accounts,
        private PDO $pdo,
    ) {
    }

    public function create(
        int $userId,
        int $fromAccountId,
        int $toAccountId,
        string $amount,
        ?string $description,
        string $transferDate
    ): Transfer {
        if (!Money::isPositive($amount)) {
            throw new RuntimeException('Amount must be greater than zero.');
        }

        if ($fromAccountId === $toAccountId) {
            throw new RuntimeException('Source and destination accounts must be different.');
        }

        $from = $this->accounts->findById($fromAccountId, $userId);
        $to = $this->accounts->findById($toAccountId, $userId);

        if ($from === null || $to === null) {
            throw new RuntimeException('Account not found.');
        }

        if (Money::compare($from->balance, $amount) < 0) {
            throw new RuntimeException('Insufficient balance in the source account.');
        }

        $this->pdo->beginTransaction();

        try {
            $transfer = $this->transfers->create(
                $userId,
                $fromAccountId,
                $toAccountId,
                $amount,
                $description,
                $transferDate
            );

            if ($transfer === null) {
                throw new RuntimeException('Could not create the transfer.');
            }

            $this->accounts->updateBalance(
                $fromAccountId,
                Money::subtract($from->balance, $amount)
            );

            $this->accounts->updateBalance(
                $toAccountId,
                Money::add($to->balance, $amount)
            );

            $this->pdo->commit();

            return $transfer;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function void(int $userId, int $id): void
    {
        $transfer = $this->transfers->findById($id, $userId);
        if ($transfer === null) {
            throw new RuntimeException('Transfer not found.');
        }
        if ($transfer->isVoided) {
            throw new RuntimeException('Transfer is already voided.');
        }

        $from = $this->accounts->findById($transfer->fromAccountId, $userId);
        $to = $this->accounts->findById($transfer->toAccountId, $userId);

        if ($from === null || $to === null) {
            throw new RuntimeException('Account not found.');
        }

        $this->pdo->beginTransaction();

        try {
            $this->transfers->markVoided($id);

            // Reverse the transfer: add back to source, subtract from destination
            $this->accounts->updateBalance(
                $transfer->fromAccountId,
                Money::add($from->balance, $transfer->amount)
            );

            $this->accounts->updateBalance(
                $transfer->toAccountId,
                Money::subtract($to->balance, $transfer->amount)
            );

            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function list(int $userId): array
    {
        return $this->transfers->findByUser($userId);
    }
}
