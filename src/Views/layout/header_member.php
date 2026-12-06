<?php
$user = current_user();
$username = $user['username'] ?? 'Member';
$initials = user_initials($username);
?>
<header class="top-header">
    <div class="container header-inner">
        <div class="header-left">
            <a href="<?= e(url('/dashboard')) ?>" class="brand-link">
                <img src="<?= e(asset('images/logo.png')) ?>" alt="Gym Tracker logo" class="brand-logo" width="38" height="38">
                <span class="brand-name">Cgym</span>
            </a>
        </div>

        <nav class="header-center desktop-nav" aria-label="Member navigation">
            <a href="<?= e(url('/dashboard')) ?>" class="nav-link <?= is_active_nav('/dashboard', true) ? 'active' : '' ?>">Home</a>
            <a href="<?= e(url('/workouts')) ?>" class="nav-link <?= is_active_nav('/workouts') ? 'active' : '' ?>">Workouts</a>
            <a href="<?= e(url('/exercises')) ?>" class="nav-link <?= is_active_nav('/exercises') ? 'active' : '' ?>">Exercises</a>
            <a href="<?= e(url('/progress')) ?>" class="nav-link <?= is_active_nav('/progress') ? 'active' : '' ?>">Progress</a>
        </nav>

        <div class="header-right desktop-user">
            <a href="<?= e(url('/profile')) ?>" class="user-pill <?= is_active_nav('/profile') ? 'active' : '' ?>" title="View profile" aria-label="View profile for <?= e($username) ?>" <?= is_active_nav('/profile') ? 'aria-current="page"' : '' ?>>
                <span class="avatar-circle" aria-hidden="true"><?= e($initials) ?></span>
                <span class="user-pill-name"><?= e($username) ?></span>
            </a>
            <form method="POST" action="<?= e(url('/logout')) ?>" class="logout-form">
                <?= Csrf::field() ?>
                <button type="submit" class="nav-logout-btn">Logout</button>
            </form>
        </div>

        <button type="button" class="hamburger-btn" id="mobileNavToggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobileNavDrawer">
            <span></span><span></span><span></span>
        </button>
    </div>

    <div class="mobile-nav-drawer" id="mobileNavDrawer" hidden>
        <div class="container mobile-nav-inner">
            <a href="<?= e(url('/profile')) ?>" class="mobile-user-banner <?= is_active_nav('/profile') ? 'active' : '' ?>" title="View profile" <?= is_active_nav('/profile') ? 'aria-current="page"' : '' ?>>
                <span class="avatar-circle" aria-hidden="true"><?= e($initials) ?></span>
                <div>
                    <div class="mobile-user-name"><?= e($username) ?></div>
                    <div class="mobile-user-role">Member Account</div>
                </div>
            </a>
            <a href="<?= e(url('/dashboard')) ?>" class="mobile-nav-link <?= is_active_nav('/dashboard', true) ? 'active' : '' ?>">Home</a>
            <a href="<?= e(url('/workouts')) ?>" class="mobile-nav-link <?= is_active_nav('/workouts') ? 'active' : '' ?>">Workouts</a>
            <a href="<?= e(url('/exercises')) ?>" class="mobile-nav-link <?= is_active_nav('/exercises') ? 'active' : '' ?>">Exercises</a>
            <a href="<?= e(url('/progress')) ?>" class="mobile-nav-link <?= is_active_nav('/progress') ? 'active' : '' ?>">Progress</a>
            <form method="POST" action="<?= e(url('/logout')) ?>" class="mobile-logout-form">
                <?= Csrf::field() ?>
                <button type="submit" class="mobile-logout-btn">Logout</button>
            </form>
        </div>
    </div>
</header>
