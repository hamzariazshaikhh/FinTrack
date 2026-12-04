<?php

declare(strict_types=1);

namespace FinTrack\Services;

use FinTrack\Models\Account;
use FinTrack\Repositories\AccountRepository;
use RuntimeException;

final class AccountService
{
    public function __construct(private AccountRepository $accounts)
    {
    }

    public function create(int $userId, string $name, string $type): Account
    {
        $account = $this->accounts->create($userId, $name, $type);

        if ($account === null) {
            throw new RuntimeException('Could not create the account.');
        }

        return $account;
    }

    public function list(int $userId): array
    {
        return $this->accounts->findByUser($userId);
    }

    public function get(int $userId, int $id): Account
    {
        $account = $this->accounts->findById($id, $userId);

        if ($account === null) {
            throw new RuntimeException('Account not found.');
        }

        return $account;
    }
}
