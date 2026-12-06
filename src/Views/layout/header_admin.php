<?php
$user = current_user();
$username = $user['username'] ?? 'Admin';
$initials = user_initials($username);
?>
<header class="top-header">
    <div class="container header-inner">
        <div class="header-left">
            <a href="<?= e(url('/admin')) ?>" class="brand-link">
                <img src="<?= e(asset('images/logo.png')) ?>" alt="Gym Tracker logo" class="brand-logo" width="38" height="38">
                <span class="brand-name">Cgym</span>
                <span class="role-chip">Admin</span>
            </a>
        </div>

        <nav class="header-center desktop-nav" aria-label="Administrator navigation">
            <a href="<?= e(url('/admin')) ?>" class="nav-link <?= is_active_nav('/admin', true) ? 'active' : '' ?>">Home</a>
            <a href="<?= e(url('/admin/exercises')) ?>" class="nav-link <?= is_active_nav('/admin/exercises') ? 'active' : '' ?>">Exercises</a>
            <a href="<?= e(url('/admin/members')) ?>" class="nav-link <?= is_active_nav('/admin/members') ? 'active' : '' ?>">Members</a>
        </nav>

        <div class="header-right desktop-user">
            <a href="<?= e(url('/admin/profile')) ?>" class="user-pill <?= is_active_nav('/admin/profile') ? 'active' : '' ?>" title="Administrator profile" aria-label="View administrator profile for <?= e($username) ?>" <?= is_active_nav('/admin/profile') ? 'aria-current="page"' : '' ?>>
                <span class="avatar-circle avatar-admin" aria-hidden="true"><?= e($initials) ?></span>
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
            <a href="<?= e(url('/admin/profile')) ?>" class="mobile-user-banner <?= is_active_nav('/admin/profile') ? 'active' : '' ?>" title="Administrator profile" <?= is_active_nav('/admin/profile') ? 'aria-current="page"' : '' ?>>
                <span class="avatar-circle avatar-admin" aria-hidden="true"><?= e($initials) ?></span>
                <div>
                    <div class="mobile-user-name"><?= e($username) ?></div>
                    <div class="mobile-user-role">Administrator</div>
                </div>
            </a>
            <a href="<?= e(url('/admin')) ?>" class="mobile-nav-link <?= is_active_nav('/admin', true) ? 'active' : '' ?>">Home</a>
            <a href="<?= e(url('/admin/exercises')) ?>" class="mobile-nav-link <?= is_active_nav('/admin/exercises') ? 'active' : '' ?>">Exercises</a>
            <a href="<?= e(url('/admin/members')) ?>" class="mobile-nav-link <?= is_active_nav('/admin/members') ? 'active' : '' ?>">Members</a>
            <form method="POST" action="<?= e(url('/logout')) ?>" class="mobile-logout-form">
                <?= Csrf::field() ?>
                <button type="submit" class="mobile-logout-btn">Logout</button>
            </form>
        </div>
    </div>
</header>
