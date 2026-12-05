<?php

declare(strict_types=1);

namespace FinTrack\Controllers;

use FinTrack\Core\Controller;
use FinTrack\Core\View;
use FinTrack\Services\AccountService;
use FinTrack\Services\AuthService;
use FinTrack\Services\TransactionService;

final class ReportController extends Controller
{
    public function __construct(
        private AuthService $auth,
        private TransactionService $transactions,
        private AccountService $accounts,
    ) {
    }

    public function index(): string
    {
        $user = $this->auth->currentUser();

        if ($user === null) {
            return $this->redirect('/login');
        }

        return View::renderWithLayout('reports/index', [
            'user'              => $user,
            'accounts'          => $this->accounts->list($user->id),
            'monthlyTotals'     => $this->transactions->monthlyTotals($user->id, 6),
            'expenseByCategory' => $this->transactions->expenseByCategory($user->id),
        ]);
    }
}
