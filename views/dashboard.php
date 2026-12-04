<?php
/** @var \FinTrack\Models\User $user */
?>

<div class="p-4 mb-4 bg-white rounded-4 shadow-sm">
    <h1 class="h3 mb-1">Welcome, <?= htmlspecialchars($user->name) ?> 👋</h1>
    <p class="text-muted mb-3">Here's your financial overview.</p>
    <div class="d-flex gap-2 flex-wrap">
        <a href="/accounts" class="btn btn-primary btn-sm">Manage accounts</a>
        <a href="/transactions" class="btn btn-outline-primary btn-sm">Add transaction</a>
        <a href="/profile" class="btn btn-outline-secondary btn-sm">Profile</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <span class="stat-label">Accounts</span>
                <span class="stat-value">0</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <span class="stat-label">Income (PKR)</span>
                <span class="stat-value">0.00</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <span class="stat-label">Expenses (PKR)</span>
                <span class="stat-value">0.00</span>
            </div>
        </div>
    </div>
</div>
