<div class="auth-layout">
    <section class="auth-hero card card-soft">
        <span class="badge badge-green">Cgym Workout Tracker System</span>
        <h1 class="auth-hero-title">Train smarter. Log every rep. Track real progress.</h1>
        <p class="auth-hero-copy">
            A clean, structured workspace to log strength and conditioning sessions, browse the exercise library, and monitor your consistency over time.
        </p>

        <div class="auth-highlights">
            <div class="highlight-item">
                <span class="highlight-dot"></span>
                <div>
                    <strong>Structured Workout Logs</strong>
                    <p>Record exercises, sets, reps, load in kg, and session notes in seconds.</p>
                </div>
            </div>
            <div class="highlight-item">
                <span class="highlight-dot"></span>
                <div>
                    <strong>Real Database Analytics</strong>
                    <p>Weekly/monthly targets, exercise frequency, and total training time.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="auth-card card">
        <h2 class="page-title">Sign In</h2>
        <p class="page-subtitle">Enter your email or username and password to continue.</p>

        <form method="POST" action="<?= e(url('/login')) ?>" class="stack-form" data-validate-form>
            <?= Csrf::field() ?>

            <div class="form-group">
                <label for="identifier" class="form-label">Email or Username</label>
                <input type="text" id="identifier" name="identifier" class="form-control" required autocomplete="username" placeholder="example@gmail.com" value="<?= e(old('identifier')) ?>">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password" placeholder="Enter your password">
            </div>

            <button type="submit" class="btn btn-primary btn-full">Sign In</button>
        </form>

        <div class="auth-footer-links">
            <span>New to Gym Tracker?</span>
            <a href="<?= e(url('/register')) ?>" class="text-link">Create New Account</a>
        </div>
    </section>
</div>
