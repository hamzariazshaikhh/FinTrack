<?php
/** @var \FinTrack\Models\User $user */
/** @var \FinTrack\Models\Account[] $accounts */
/** @var array<int, array{month: string, income: string, expense: string}> $monthlyTotals */
/** @var array<int, array{category: string, total: string}> $expenseByCategory */
?>

<h1 class="mb-4">Reports</h1>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Monthly summary (last 6 months)</h2>
                <?php if ($monthlyTotals === []): ?>
                    <p class="text-muted mb-0">No data yet.</p>
                <?php else: ?>
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th class="text-end">Income</th>
                                <th class="text-end">Expenses</th>
                                <th class="text-end">Net</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($monthlyTotals as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['month']) ?></td>
                                    <td class="text-end text-success"><?= htmlspecialchars($row['income']) ?></td>
                                    <td class="text-end text-danger"><?= htmlspecialchars($row['expense']) ?></td>
                                    <td class="text-end">
                                        <?= htmlspecialchars(bcsub($row['income'], $row['expense'], 2)) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Spending by category</h2>
                <?php if ($expenseByCategory === []): ?>
                    <p class="text-muted mb-0">No expenses yet.</p>
                <?php else: ?>
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th class="text-end">Total (PKR)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($expenseByCategory as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['category']) ?></td>
                                    <td class="text-end"><?= htmlspecialchars($row['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Account balances</h2>
                <?php if ($accounts === []): ?>
                    <p class="text-muted mb-0">No accounts yet.</p>
                <?php else: ?>
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Type</th>
                                <th class="text-end">Balance (PKR)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($accounts as $account): ?>
                                <tr>
                                    <td><?= htmlspecialchars($account->name) ?></td>
                                    <td><?= htmlspecialchars($account->type) ?></td>
                                    <td class="text-end"><?= htmlspecialchars($account->balance) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
