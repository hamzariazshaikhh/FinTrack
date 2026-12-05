<?php
/** @var \FinTrack\Models\User $user */
/** @var \FinTrack\Models\Transfer[] $transfers */
/** @var \FinTrack\Models\Account[] $accounts */
/** @var array<string, string> $errors */
/** @var array<string, mixed> $old */

$accountNames = [];
foreach ($accounts as $account) {
    $accountNames[$account->id] = $account->name;
}
?>

<h1 class="mb-4">Transfers</h1>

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
                <h2 class="h5">Add transfer</h2>
                <form method="post" action="/transfers" novalidate>
                    <?= \FinTrack\Core\Csrf::field() ?>

                    <div class="mb-3">
                        <label for="from_account_id" class="form-label">From account</label>
                        <select class="form-select" id="from_account_id" name="from_account_id" required>
                            <option value="">Select source</option>
                            <?php foreach ($accounts as $account): ?>
                                <option value="<?= $account->id ?>"
                                    <?= (string) ($old['from_account_id'] ?? '') === (string) $account->id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($account->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="to_account_id" class="form-label">To account</label>
                        <select class="form-select" id="to_account_id" name="to_account_id" required>
                            <option value="">Select destination</option>
                            <?php foreach ($accounts as $account): ?>
                                <option value="<?= $account->id ?>"
                                    <?= (string) ($old['to_account_id'] ?? '') === (string) $account->id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($account->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount (PKR)</label>
                        <input type="text" class="form-control" id="amount" name="amount"
                               value="<?= htmlspecialchars($old['amount'] ?? '') ?>" placeholder="0.00" required>
                    </div>

                    <div class="mb-3">
                        <label for="transfer_date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="transfer_date" name="transfer_date"
                               value="<?= htmlspecialchars($old['transfer_date'] ?? date('Y-m-d')) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <input type="text" class="form-control" id="description" name="description"
                               value="<?= htmlspecialchars($old['description'] ?? '') ?>">
                    </div>

                    <button type="submit" class="btn btn-primary">Transfer</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h2 class="h5">Recent transfers</h2>
                <?php if ($transfers === []): ?>
                    <p class="text-muted mb-0">No transfers yet.</p>
                <?php else: ?>
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Description</th>
                                <th class="text-end">Amount</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transfers as $transfer): ?>
                                <tr>
                                    <td><?= htmlspecialchars($transfer->transferDate) ?></td>
                                    <td><?= htmlspecialchars($accountNames[$transfer->fromAccountId] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($accountNames[$transfer->toAccountId] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($transfer->description ?? '-') ?></td>
                                    <td class="text-end"><?= htmlspecialchars($transfer->amount) ?></td>
                                    <td class="text-end">
                                        <?php if (!$transfer->isVoided): ?>
                                            <form method="post"
                                                  action="/transfers/<?= $transfer->id ?>/void"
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
