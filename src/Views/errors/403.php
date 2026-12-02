<section class="card empty-state-card">
    <span class="badge badge-danger">403 Forbidden</span>
    <h1 class="page-title">Access Denied</h1>
    <p class="muted-text">You do not have permission to view this page with your current account role.</p>
    <div class="btn-row">
        <a href="<?= e(url(is_admin() ? '/admin' : (is_logged_in() ? '/dashboard' : '/login'))) ?>" class="btn btn-primary">Return Home</a>
    </div>
</section>
