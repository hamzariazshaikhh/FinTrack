<?php
/** @var \FinTrack\Models\User $user */
/** @var array<string, string> $errors */
/** @var array<string, mixed> $old */
?>

<div class="d-flex align-items-center gap-3 mb-4">
    <div class="avatar-lg bg-primary text-white rounded-circle">
        <?= htmlspecialchars(strtoupper(substr($user->name, 0, 1))) ?>
    </div>
    <div>
        <h1 class="h3 mb-1">Profile</h1>
        <p class="text-muted mb-0"><?= htmlspecialchars($user->email) ?></p>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Details</h2>
                <form method="post" action="/profile/update" novalidate>
                    <?= \FinTrack\Core\Csrf::field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?= htmlspecialchars($old['name'] ?? $user->name) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= htmlspecialchars($old['email'] ?? $user->email) ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Change password</h2>
                <form method="post" action="/profile/password" novalidate>
                    <?= \FinTrack\Core\Csrf::field() ?>

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current password</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label">New password</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm new password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Update password</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Quick actions</h2>
                <div class="d-grid gap-2">
                    <a href="/dashboard" class="btn btn-primary">Dashboard</a>
                    <a href="/accounts" class="btn btn-outline-primary">Accounts</a>
                    <a href="/categories" class="btn btn-outline-primary">Categories</a>
                    <a href="/transactions" class="btn btn-outline-primary">Transactions</a>
                </div>
            </div>
        </div>
    </div>
</div>
