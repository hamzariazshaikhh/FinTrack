<?php

declare(strict_types=1);

namespace FinTrack\Controllers;

use FinTrack\Core\Controller;
use FinTrack\Core\View;
use FinTrack\Services\AccountService;
use FinTrack\Services\AuthService;
use FinTrack\Services\CategoryService;
use FinTrack\Services\TransactionService;
use FinTrack\Support\Money;

final class DashboardController extends Controller
{
    public function __construct(
        private AuthService $auth,
        private AccountService $accounts,
        private TransactionService $transactions,
        private CategoryService $categories,
    ) {
    }

    public function index(): string
    {
        $user = $this->auth->currentUser();

        if ($user === null) {
            return $this->redirect('/login');
        }

        $accounts = $this->accounts->list($user->id);
        $transactions = $this->transactions->list($user->id);
        $categories = $this->categories->list($user->id);

        $totalBalance = '0.00';
        foreach ($accounts as $account) {
            $totalBalance = Money::add($totalBalance, $account->balance);
        }

        $income = Money::add($this->transactions->sumByType($user->id, 'income'), '0');
        $expenses = Money::add($this->transactions->sumByType($user->id, 'expense'), '0');

        return View::renderWithLayout('dashboard', [
            'user'              => $user,
            'accounts'          => $accounts,
            'transactions'      => array_slice($transactions, 0, 5),
            'categories'        => $categories,
            'totalBalance'      => $totalBalance,
            'income'            => $income,
            'expenses'          => $expenses,
            'monthlyTotals'     => $this->transactions->monthlyTotals($user->id, 6),
            'expenseByCategory' => $this->transactions->expenseByCategory($user->id),
        ]);
    }
}
