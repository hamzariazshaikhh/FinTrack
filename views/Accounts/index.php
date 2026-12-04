<?php
/** @var \FinTrack\Models\User $user */
/** @var \FinTrack\Models\Account[] $accounts */
/** @var array<string, string> $errors */
/** @var array<string, mixed> $old */
?>




<h1 class="mb-4">Accounts</h1>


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
                <h2 class="h5">Add account</h2>
                <form method="post" action="/accounts" novalidate>
                    <?= \FinTrack\Core\Csrf::field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?= htmlspecialchars($old['name'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Type</label>
                        <select class="form-select" id="type" name="type">
                            <?php
                            $types = ['bank' => 'Bank', 'credit' => 'Credit card', 'cash' => 'Cash', 'e_wallet' => 'E-wallet'];
                            foreach ($types as $value => $label): ?>
                                <option value="<?= $value ?>" <?= ($old['type'] ?? 'bank') === $value ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Add</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h2 class="h5">Your accounts</h2>
                <?php if ($accounts === []): ?>
                    <p class="text-muted mb-0">No accounts yet.</p>
                <?php else: ?>
                    <table class="table table-striped align-middle">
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
