<?php
/** @var \FinTrack\Models\User $user */
/** @var \FinTrack\Models\Account[] $accounts */
/** @var \FinTrack\Models\Transaction[] $transactions */
/** @var \FinTrack\Models\Category[] $categories */
/** @var string $totalBalance */
/** @var string $income */
/** @var string $expenses */
/** @var array<int, array{month: string, income: string, expense: string}> $monthlyTotals */
/** @var array<int, array{category: string, total: string}> $expenseByCategory */

$categoryNames = [];
foreach ($categories as $category) {
    $categoryNames[$category->id] = $category->name;
}
?>

<div class="p-4 mb-4 bg-white rounded-4 shadow-sm">
    <h1 class="h3 mb-1">Welcome, <?= htmlspecialchars($user->name) ?> 👋</h1>
    <p class="text-muted mb-3">Here's your financial overview.</p>
    <div class="d-flex gap-2 flex-wrap">
        <a href="/accounts" class="btn btn-primary btn-sm">Manage accounts</a>
        <a href="/transactions" class="btn btn-outline-primary btn-sm">Add transaction</a>
        <a href="/reports" class="btn btn-outline-primary btn-sm">Reports</a>
        <a href="/profile" class="btn btn-outline-secondary btn-sm">Profile</a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <span class="stat-label">Total balance (PKR)</span>
                <span class="stat-value"><?= htmlspecialchars($totalBalance) ?></span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <span class="stat-label">Income (PKR)</span>
                <span class="stat-value text-success"><?= htmlspecialchars($income) ?></span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <span class="stat-label">Expenses (PKR)</span>
                <span class="stat-value text-danger"><?= htmlspecialchars($expenses) ?></span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <span class="stat-label">Accounts</span>
                <span class="stat-value"><?= count($accounts) ?></span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Income vs Expenses (last 6 months)</h2>
                <canvas id="monthlyChart" height="120"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Spending by category</h2>
                <canvas id="categoryChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Accounts</h2>
                    <a href="/accounts" class="btn btn-sm btn-outline-primary">Manage</a>
                </div>
                <?php if ($accounts === []): ?>
                    <p class="text-muted mb-0">No accounts yet. <a href="/accounts">Add one</a>.</p>
                <?php else: ?>
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr><th>Name</th><th class="text-end">Balance</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($accounts as $account): ?>
                                <tr>
                                    <td><?= htmlspecialchars($account->name) ?></td>
                                    <td class="text-end"><?= htmlspecialchars($account->balance) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Recent transactions</h2>
                    <a href="/transactions" class="btn btn-sm btn-outline-primary">View all</a>
                </div>
                <?php if ($transactions === []): ?>
                    <p class="text-muted mb-0">No transactions yet. <a href="/transactions">Add one</a>.</p>
                <?php else: ?>
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $transaction): ?>
                                <tr>
                                    <td><?= htmlspecialchars($transaction->transactionDate) ?></td>
                                    <td><?= htmlspecialchars($transaction->type) ?></td>
                                    <td><?= htmlspecialchars($categoryNames[$transaction->categoryId] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($transaction->description ?? '-') ?></td>
                                    <td class="text-end"><?= htmlspecialchars($transaction->amount) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const monthly = <?= json_encode($monthlyTotals, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const byCategory = <?= json_encode($expenseByCategory, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: monthly.map(m => m.month),
            datasets: [
                { label: 'Income', data: monthly.map(m => Number(m.income)), backgroundColor: '#22c55e' },
                { label: 'Expenses', data: monthly.map(m => Number(m.expense)), backgroundColor: '#ef4444' }
            ]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: byCategory.map(c => c.category),
            datasets: [{ data: byCategory.map(c => Number(c.total)) }]
        },
        options: { responsive: true }
    });
</script>
