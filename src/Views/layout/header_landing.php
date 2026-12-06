<header class="landing-header">
    <div class="landing-header-inner">
        <a href="#home" class="landing-brand"><img src="<?= e(asset('images/logo.png')) ?>" alt="" width="38" height="38"><span>Cgym</span></a>
        <nav class="landing-nav" aria-label="Main navigation">
            <a href="#home">Home</a><a href="#about">About</a><a href="#features">Features</a><a href="#contact">Contact</a>
        </nav>
        <div class="landing-auth-links"><a href="<?= e(url('/login')) ?>" class="landing-login">Login</a><a href="<?= e(url('/register')) ?>" class="landing-register">Register</a></div>
        <button type="button" class="hamburger-btn landing-menu-toggle" id="mobileNavToggle" aria-label="Open navigation menu" aria-expanded="false" aria-controls="landingMobileNav"><span></span><span></span><span></span></button>
    </div>
    <nav class="landing-mobile-nav" id="landingMobileNav" hidden aria-label="Mobile navigation">
        <a href="#home">Home</a><a href="#about">About</a><a href="#features">Features</a><a href="#contact">Contact</a>
        <a href="<?= e(url('/login')) ?>">Login</a><a href="<?= e(url('/register')) ?>" class="landing-mobile-register">Register</a>
    </nav>
</header>
