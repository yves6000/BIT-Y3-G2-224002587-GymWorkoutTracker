<div class="page-header">
    <div>
        <h1 class="page-title">Add Member</h1>
        <p class="page-subtitle">Create a member account. The member can sign in with the email and password you set.</p>
    </div>
    <a href="<?= e(url('/admin/members')) ?>" class="btn btn-secondary-outline">Back to Members</a>
</div>

<div class="auth-layout">
    <section class="auth-card card">
        <form method="POST" action="<?= e(url('/admin/members/store')) ?>" class="stack-form" data-validate-form>
            <?= Csrf::field() ?>

            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username" class="form-control" required minlength="3" maxlength="30" pattern="[a-zA-Z0-9_.\-]+" autocomplete="username" value="<?= e(old('username')) ?>">
                <span class="form-hint">3-30 characters; use letters, numbers, dots, underscores, or hyphens.</span>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required maxlength="120" autocomplete="email" value="<?= e(old('email')) ?>">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Temporary Password</label>
                <input type="password" id="password" name="password" class="form-control" required minlength="8" autocomplete="new-password">
                <span class="form-hint">At least 8 characters. Share it with the member securely.</span>
            </div>

            <div class="form-group">
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="8" autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-primary btn-full">Create Member Account</button>
        </form>
    </section>
</div>
<?php clear_old(); ?>
