<?php

declare(strict_types=1);

namespace FinTrack\Controllers;

use FinTrack\Core\Controller;
use FinTrack\Core\Csrf;
use FinTrack\Core\View;
use FinTrack\Models\User;
use FinTrack\Services\AccountService;
use FinTrack\Services\AuthService;
use FinTrack\Services\CategoryService;
use FinTrack\Services\TransactionService;
use FinTrack\Support\Validator;
use RuntimeException;

final class TransactionController extends Controller
{
    public function __construct(
        private AuthService $auth,
        private TransactionService $transactions,
        private AccountService $accounts,
        private CategoryService $categories,
    ) {
    }

    public function index(): string
    {
        $user = $this->requireUser();

        return View::renderWithLayout('transactions/index', [
            'user'         => $user,
            'transactions' => $this->transactions->list($user->id),
            'accounts'     => $this->accounts->list($user->id),
            'categories'   => $this->categories->list($user->id),
            'errors'       => [],
            'old'          => [],
        ]);
    }

    public function store(): string
    {
        Csrf::validate($_POST['_csrf_token'] ?? null);

        $user = $this->requireUser();

        $accountId = (int) ($_POST['account_id'] ?? 0);
        $categoryId = isset($_POST['category_id']) && $_POST['category_id'] !== ''
            ? (int) $_POST['category_id']
            : null;
        $type = (string) ($_POST['type'] ?? 'expense');
        $amount = trim((string) ($_POST['amount'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $date = (string) ($_POST['transaction_date'] ?? date('Y-m-d'));

        $errors = Validator::validateTransaction($accountId, $type, $amount, $date);

        if ($errors !== []) {
            return View::renderWithLayout('transactions/index', [
                'user'         => $user,
                'transactions' => $this->transactions->list($user->id),
                'accounts'     => $this->accounts->list($user->id),
                'categories'   => $this->categories->list($user->id),
                'errors'       => $errors,
                'old'          => [
                    'account_id'       => $accountId,
                    'category_id'      => $categoryId,
                    'type'             => $type,
                    'amount'           => $amount,
                    'description'      => $description,
                    'transaction_date' => $date,
                ],
            ]);
        }

        try {
            $this->transactions->create(
                $user->id,
                $accountId,
                $categoryId,
                $type,
                $amount,
                $description !== '' ? $description : null,
                $date
            );
        } catch (RuntimeException $e) {
            return View::renderWithLayout('transactions/index', [
                'user'         => $user,
                'transactions' => $this->transactions->list($user->id),
                'accounts'     => $this->accounts->list($user->id),
                'categories'   => $this->categories->list($user->id),
                'errors'       => ['amount' => $e->getMessage()],
                'old'          => [
                    'account_id'       => $accountId,
                    'category_id'      => $categoryId,
                    'type'             => $type,
                    'amount'           => $amount,
                    'description'      => $description,
                    'transaction_date' => $date,
                ],
            ]);
        }

        return $this->redirect('/transactions');
    }

    public function void(array $params): string
    {
        Csrf::validate($_POST['_csrf_token'] ?? null);

        $user = $this->requireUser();
        $id = (int) ($params['id'] ?? 0);

        try {
            $this->transactions->void($user->id, $id);
        } catch (RuntimeException $e) {
            // Phase 5: silently redirect; later add flash messages.
        }

        return $this->redirect('/transactions');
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
