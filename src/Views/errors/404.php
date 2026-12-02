<section class="card empty-state-card">
    <span class="badge badge-green">404 Not Found</span>
    <h1 class="page-title">Page Not Found</h1>
    <p class="muted-text">The page or record you requested does not exist or could not be accessed.</p>
    <div class="btn-row">
        <a href="<?= e(url(is_admin() ? '/admin' : (is_logged_in() ? '/dashboard' : '/login'))) ?>" class="btn btn-primary">Return Home</a>
    </div>
</section>
