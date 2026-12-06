<?php
$flash = get_flash();
$user = current_user();
$role = current_user_role();
$styleVersion = filemtime(PUBLIC_PATH . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'style.css');
$scriptVersion = filemtime(PUBLIC_PATH . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'js' . DIRECTORY_SEPARATOR . 'app.js');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="app-base-url" content="<?= e(base_path()) ?>">
    <meta name="csrf-token" content="<?= e(Csrf::token()) ?>">
    <title><?= e(($pageTitle ?? 'Home') . ' — ' . APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/style.css') . '?v=' . $styleVersion) ?>">
</head>
<body>
    <?php
    if ($isLandingPage ?? false) {
        require SRC_PATH . '/Views/layout/header_landing.php';
    } elseif (is_logged_in() && $role === 'admin') {
        require SRC_PATH . '/Views/layout/header_admin.php';
    } elseif (is_logged_in()) {
        require SRC_PATH . '/Views/layout/header_member.php';
    } else {
        require SRC_PATH . '/Views/layout/header_guest.php';
    }
    ?>

    <?php if ($isLandingPage ?? false): ?>
    <main class="landing-main">
        <?php if ($flash): ?>
            <div class="container">
                <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="alert">
                    <span class="alert-dot" aria-hidden="true"></span>
                    <span><?= e($flash['message']) ?></span>
                </div>
            </div>
        <?php endif; ?>
        <?= $content ?>
    </main>
    <footer class="landing-footer" id="contact">
        <div class="landing-footer-inner">
            <div class="landing-footer-brand">
                <a href="<?= e(url('/')) ?>" class="landing-footer-logo"><img src="<?= e(asset('images/logo.png')) ?>" alt="" width="34" height="34"><strong>Cgym</strong></a>
                <p>Make every session count.</p>
            </div>
            <div class="landing-footer-links">
                <strong>Quick links</strong>
                <a href="#home">Home</a><a href="#about">About</a><a href="#features">Features</a>
            </div>
            <div class="landing-footer-links">
                <strong>Get in touch</strong>
                <a href="<?= e(url('/login')) ?>">Sign in to your account</a>
                <a href="<?= e(url('/register')) ?>">Create an account</a>
                <span>For account assistance, contact your Gym Tracker administrator.</span>
            </div>
            <div class="landing-footer-bottom"><span>&copy; <?= date('Y') ?> Gym Tracker. All rights reserved.</span><a href="#home">Back to top ↑</a></div>
        </div>
    </footer>
    <?php else: ?>
    <main class="main-content">
        <div class="container">
            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="alert">
                    <span class="alert-dot" aria-hidden="true"></span>
                    <span><?= e($flash['message']) ?></span>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>.</span>
            <span class="footer-note">Consistent training, measurable progress.</span>
        </div>
    </footer>
    <?php endif; ?>

    <div id="confirmModal" class="modal-backdrop" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle">
        <div class="modal-card modal-card-sm">
            <h3 id="confirmModalTitle" class="modal-title">Confirm Action</h3>
            <p id="confirmModalMessage" class="modal-text">Are you sure you want to proceed?</p>
            <div class="modal-actions">
                <button type="button" id="confirmModalCancel" class="btn btn-secondary">Cancel</button>
                <button type="button" id="confirmModalAccept" class="btn btn-danger">Confirm</button>
            </div>
        </div>
    </div>

    <div id="exerciseModal" class="modal-backdrop" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="exerciseModalTitle">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <span id="exerciseModalBadge" class="badge badge-green">Muscle Group</span>
                    <h3 id="exerciseModalTitle" class="modal-title">Exercise Name</h3>
                </div>
                <button type="button" id="exerciseModalClose" class="icon-btn" aria-label="Close modal">&times;</button>
            </div>
            <p id="exerciseModalDesc" class="modal-text"></p>
            <div class="modal-actions">
                <button type="button" id="exerciseModalOk" class="btn btn-primary">Close</button>
            </div>
        </div>
    </div>

    <script src="<?= e(asset('js/app.js') . '?v=' . $scriptVersion) ?>" defer></script>
</body>
</html>
