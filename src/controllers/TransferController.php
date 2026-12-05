<?php

declare(strict_types=1);

namespace FinTrack\Controllers;

use FinTrack\Core\Controller;
use FinTrack\Core\Csrf;
use FinTrack\Core\View;
use FinTrack\Models\User;
use FinTrack\Services\AccountService;
use FinTrack\Services\AuthService;
use FinTrack\Services\TransferService;
use FinTrack\Support\Validator;
use RuntimeException;

final class TransferController extends Controller
{
    public function __construct(
        private AuthService $auth,
        private TransferService $transfers,
        private AccountService $accounts,
    ) {
    }

    public function index(): string
    {
        $user = $this->requireUser();

        return View::renderWithLayout('transfers/index', [
            'user'      => $user,
            'transfers' => $this->transfers->list($user->id),
            'accounts'  => $this->accounts->list($user->id),
            'errors'    => [],
            'old'       => [],
        ]);
    }

    public function store(): string
    {
        Csrf::validate($_POST['_csrf_token'] ?? null);

        $user = $this->requireUser();

        $fromAccountId = (int) ($_POST['from_account_id'] ?? 0);
        $toAccountId = (int) ($_POST['to_account_id'] ?? 0);
        $amount = trim((string) ($_POST['amount'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $date = (string) ($_POST['transfer_date'] ?? date('Y-m-d'));

        $errors = Validator::validateTransfer($fromAccountId, $toAccountId, $amount, $date);

        if ($fromAccountId > 0 && $fromAccountId === $toAccountId) {
            $errors['to_account_id'] = 'Source and destination accounts must be different.';
        }

        $old = [
            'from_account_id' => $fromAccountId,
            'to_account_id'   => $toAccountId,
            'amount'          => $amount,
            'description'     => $description,
            'transfer_date'   => $date,
        ];

        if ($errors !== []) {
            return View::renderWithLayout('transfers/index', [
                'user'      => $user,
                'transfers' => $this->transfers->list($user->id),
                'accounts'  => $this->accounts->list($user->id),
                'errors'    => $errors,
                'old'       => $old,
            ]);
        }

        try {
            $this->transfers->create(
                $user->id,
                $fromAccountId,
                $toAccountId,
                $amount,
                $description !== '' ? $description : null,
                $date
            );
        } catch (RuntimeException $e) {
            return View::renderWithLayout('transfers/index', [
                'user'      => $user,
                'transfers' => $this->transfers->list($user->id),
                'accounts'  => $this->accounts->list($user->id),
                'errors'    => ['amount' => $e->getMessage()],
                'old'       => $old,
            ]);
        }

        return $this->redirect('/transfers');
    }

    public function void(array $params): string
    {
        Csrf::validate($_POST['_csrf_token'] ?? null);

        $user = $this->requireUser();
        $id = (int) ($params['id'] ?? 0);

        try {
            $this->transfers->void($user->id, $id);
        } catch (RuntimeException $e) {
            // Phase 6: silently redirect; later add flash messages.
        }

        return $this->redirect('/transfers');
    }

    private function requireUser(): User
    {
        $user = $this->auth->currentUser();

        if ($user === null) {
            header('Location: /login');
            exit;
        }

        return $user;
    }
}
