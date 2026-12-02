<header class="top-header">
    <div class="container header-inner">
        <div class="header-left">
            <a href="<?= e(url('/login')) ?>" class="brand-link">
                <img src="<?= e(asset('images/logo.png')) ?>" alt="Gym Tracker logo" class="brand-logo" width="38" height="38">
                <span class="brand-name">Cgym</span>
            </a>
        </div>

        <nav class="header-center desktop-nav" aria-label="Guest navigation">
            <a href="<?= e(url('/login')) ?>" class="nav-link <?= is_active_nav('/login', true) || is_active_nav('/', true) ? 'active' : '' ?>">Sign In</a>
            <a href="<?= e(url('/register')) ?>" class="nav-link <?= is_active_nav('/register', true) ? 'active' : '' ?>">Create Account</a>
        </nav>

        <div class="header-right desktop-user">
            <a href="<?= e(url('/register')) ?>" class="btn btn-primary btn-sm">Get Started</a>
        </div>

        <button type="button" class="hamburger-btn" id="mobileNavToggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobileNavDrawer">
            <span></span><span></span><span></span>
        </button>
    </div>

    <div class="mobile-nav-drawer" id="mobileNavDrawer" hidden>
        <div class="container mobile-nav-inner">
            <a href="<?= e(url('/login')) ?>" class="mobile-nav-link <?= is_active_nav('/login', true) || is_active_nav('/', true) ? 'active' : '' ?>">Sign In</a>
            <a href="<?= e(url('/register')) ?>" class="mobile-nav-link <?= is_active_nav('/register', true) ? 'active' : '' ?>">Create Account</a>
        </div>
    </div>
</header>
