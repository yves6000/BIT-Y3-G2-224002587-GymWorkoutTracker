<?php
$usernameVal = old('username', $profileUser['username']);
$emailVal = old('email', $profileUser['email']);
?>
<div class="page-header">
    <div>
        <h1 class="page-title">Account Profile</h1>
        <p class="page-subtitle">Manage your account identity, email address, and login password.</p>
    </div>
    <span class="badge <?= $profileUser['role'] === 'admin' ? 'badge-dark' : 'badge-green' ?>">
        <?= e(ucfirst($profileUser['role'])) ?> Account
    </span>
</div>

<div class="grid-2">
    <section class="card">
        <div class="card-header">
            <h2 class="section-title">Account Information</h2>
            <p class="muted-text">Member since <?= e(format_datetime($profileUser['created_at'])) ?></p>
        </div>

        <div class="profile-summary-strip">
            <div class="avatar-lg <?= $profileUser['role'] === 'admin' ? 'avatar-admin' : '' ?>">
                <?= e(user_initials($profileUser['username'])) ?>
            </div>
            <div>
                <div class="profile-meta-row"><strong>Username:</strong> <?= e($profileUser['username']) ?></div>
                <div class="profile-meta-row"><strong>Email:</strong> <?= e($profileUser['email']) ?></div>
                <div class="profile-meta-row"><strong>Role:</strong> <?= e(ucfirst($profileUser['role'])) ?></div>
                <div class="profile-meta-row"><strong>Created:</strong> <?= e(format_date($profileUser['created_at'])) ?></div>
            </div>
        </div>

        <form method="POST" action="<?= e(url('/profile/update')) ?>" class="stack-form" data-validate-form>
            <?= Csrf::field() ?>
            <div class="form-group">
                <label for="profile_username" class="form-label">Username</label>
                <input type="text" id="profile_username" name="username" class="form-control" required minlength="3" maxlength="30" pattern="[a-zA-Z0-9_.\-]+" value="<?= e($usernameVal) ?>">
                <span class="form-hint">3–30 characters: letters, numbers, dots, underscores, or hyphens.</span>
            </div>

            <div class="form-group">
                <label for="profile_email" class="form-label">Email Address</label>
                <input type="email" id="profile_email" name="email" class="form-control" required maxlength="120" value="<?= e($emailVal) ?>">
            </div>

            <button type="submit" class="btn btn-primary">Save Profile Changes</button>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <h2 class="section-title">Change Password</h2>
            <p class="muted-text">Use at least 8 characters with a mix of letters and numbers.</p>
        </div>

        <form method="POST" action="<?= e(url('/profile/password')) ?>" class="stack-form" data-validate-form>
            <?= Csrf::field() ?>
            <div class="form-group">
                <label for="current_password" class="form-label">Current Password</label>
                <input type="password" id="current_password" name="current_password" class="form-control" required autocomplete="current-password">
            </div>

            <div class="form-group">
                <label for="new_password" class="form-label">New Password</label>
                <input type="password" id="new_password" name="new_password" class="form-control" required minlength="8" autocomplete="new-password">
            </div>

            <div class="form-group">
                <label for="confirm_password" class="form-label">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="8" autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-secondary-outline">Update Password</button>
        </form>
    </section>
</div>
