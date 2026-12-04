<?php
/** @var \FinTrack\Models\User $user */
/** @var \FinTrack\Models\Category[] $categories */
/** @var array<string, string> $errors */
/** @var array<string, mixed> $old */
?>



<h1 class="mb-4">Categories</h1>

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
                <h2 class="h5">Add category</h2>
                <form method="post" action="/categories" novalidate>
                    <?= \FinTrack\Core\Csrf::field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?= htmlspecialchars($old['name'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Type</label>
                        <select class="form-select" id="type" name="type">
                            <option value="expense" <?= ($old['type'] ?? 'expense') === 'expense' ? 'selected' : '' ?>>Expense</option>
                            <option value="income" <?= ($old['type'] ?? '') === 'income' ? 'selected' : '' ?>>Income</option>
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
                <h2 class="h5">Your categories</h2>
                <?php if ($categories === []): ?>
                    <p class="text-muted mb-0">No categories yet.</p>
                <?php else: ?>
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr><th>Name</th><th>Type</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td><?= htmlspecialchars($category->name) ?></td>
                                    <td><?= htmlspecialchars($category->type) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
