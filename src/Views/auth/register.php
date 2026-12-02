<div class="auth-layout">
    <section class="auth-hero card card-soft">
        <span class="badge badge-green">Member Registration</span>
        <h1 class="auth-hero-title">Start your training log today.</h1>
        <p class="auth-hero-copy">
            Create your personal Gym Workout Tracker account to build workout routines, track lifting volume, and hit your weekly training targets.
        </p>
        <ul class="auth-checklist">
            <li>Unlimited workout session logging</li>
            <li>Dynamic multi-exercise set tracking</li>
            <li>Searchable exercise library by muscle group</li>
            <li>Monthly and weekly training analytics</li>
        </ul>
    </section>

    <section class="auth-card card">
        <h2 class="page-title">Create Account</h2>
        <p class="page-subtitle">All new registrations start with a Member account.</p>

        <form method="POST" action="<?= e(url('/register')) ?>" class="stack-form" data-validate-form>
            <?= Csrf::field() ?>

            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username" class="form-control" required minlength="3" maxlength="30" pattern="[a-zA-Z0-9_.\-]+" autocomplete="username" placeholder="name123" value="<?= e(old('username')) ?>">
                <span class="form-hint">3–30 characters (letters, numbers, _, ., -).</span>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required maxlength="120" autocomplete="email" placeholder="example@gamil.com" value="<?= e(old('email')) ?>">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters">
            </div>

            <div class="form-group">
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="8" autocomplete="new-password" placeholder="Repeat password">
            </div>

            <button type="submit" class="btn btn-primary btn-full">Create New Account</button>
        </form>

        <div class="auth-footer-links">
            <span>Already have an account?</span>
            <a href="<?= e(url('/login')) ?>" class="text-link">Sign in</a>
        </div>
    </section>
</div>
