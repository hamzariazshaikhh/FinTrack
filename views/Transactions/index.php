<?php
/** @var \FinTrack\Models\User $user */
/** @var \FinTrack\Models\Transaction[] $transactions */
/** @var \FinTrack\Models\Account[] $accounts */
/** @var \FinTrack\Models\Category[] $categories */
/** @var array<string, string> $errors */
/** @var array<string, mixed> $old */

$categoryNames = [];
foreach ($categories as $category) {
    $categoryNames[$category->id] = $category->name;
}
?>




<?php
$categoryNames = [];
foreach ($categories as $category) {
    $categoryNames[$category->id] = $category->name;
}
?>

<h1 class="mb-4">Transactions</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-5">
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="h5">Add transaction</h2>
                <form method="post" action="/transactions" novalidate>
                    <?= \FinTrack\Core\Csrf::field() ?>

                    <div class="mb-3">
                        <label for="type" class="form-label">Type</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="expense" <?= ($old['type'] ?? 'expense') === 'expense' ? 'selected' : '' ?>>Expense</option>
                            <option value="income" <?= ($old['type'] ?? '') === 'income' ? 'selected' : '' ?>>Income</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount (PKR)</label>
                        <input type="text" class="form-control" id="amount" name="amount"
                               value="<?= htmlspecialchars($old['amount'] ?? '') ?>" placeholder="0.00" required>
                    </div>

                    <div class="mb-3">
                        <label for="account_id" class="form-label">Account</label>
                        <select class="form-select" id="account_id" name="account_id" required>
                            <option value="">Select account</option>
                            <?php foreach ($accounts as $account): ?>
                                <option value="<?= $account->id ?>"
                                    <?= (string) ($old['account_id'] ?? '') === (string) $account->id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($account->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category (optional)</label>
                        <select class="form-select" id="category_id" name="category_id">
                            <option value="">No category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category->id ?>"
                                    <?= (string) ($old['category_id'] ?? '') === (string) $category->id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category->name) ?> (<?= htmlspecialchars($category->type) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="transaction_date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="transaction_date" name="transaction_date"
                               value="<?= htmlspecialchars($old['transaction_date'] ?? date('Y-m-d')) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <input type="text" class="form-control" id="description" name="description"
                               value="<?= htmlspecialchars($old['description'] ?? '') ?>">
                    </div>

                    <button type="submit" class="btn btn-primary">Add</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h2 class="h5">Recent transactions</h2>
                <?php if ($transactions === []): ?>
                    <p class="text-muted mb-0">No transactions yet.</p>
                <?php else: ?>
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th class="text-end">Amount</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $transaction): ?>
                                <tr>
                                    <td><?= htmlspecialchars($transaction->transactionDate) ?></td>
                                    <td><?= htmlspecialchars($transaction->type) ?></td>
                                    <td><?= htmlspecialchars(
                                            $transaction->categoryId !== null
                                            ? ($categoryNames[$transaction->categoryId] ?? '-')
                                            : '-'
                                    ) ?></td>
                                    <td><?= htmlspecialchars($transaction->description ?? '-') ?></td>
                                    <td class="text-end"><?= htmlspecialchars($transaction->amount) ?></td>
                                    <td class="text-end">
                                        <?php if (!$transaction->isVoided): ?>
                                            <form method="post"
                                                  action="/transactions/<?= $transaction->id ?>/void"
                                                  class="d-inline">
                                                <?= \FinTrack\Core\Csrf::field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Void</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Voided</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
