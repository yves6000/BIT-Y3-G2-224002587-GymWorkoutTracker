<div class="page-header">
    <div>
        <span class="badge <?= $member['role'] === 'admin' ? 'badge-dark' : 'badge-green' ?>">
            <?= e(ucfirst($member['role'])) ?> #<?= (int) $member['user_id'] ?>
        </span>
        <h1 class="page-title"><?= e($member['username']) ?></h1>
        <p class="page-subtitle"><?= e($member['email']) ?> · Registered <?= e(format_datetime($member['created_at'])) ?></p>
    </div>
    <div class="btn-row">
        <a href="<?= e(url('/admin/members')) ?>" class="btn btn-secondary-outline">Back to Members</a>
        <?php if ((int) $member['user_id'] !== current_user_id()): ?>
            <form method="POST" action="<?= e(url('/admin/members/delete')) ?>" class="inline-form" data-confirm="Delete member '<?= e($member['username']) ?>' and all of their logged workouts? This cannot be undone.">
                <?= Csrf::field() ?>
                <input type="hidden" name="user_id" value="<?= (int) $member['user_id'] ?>">
                <button type="submit" class="btn btn-danger-outline">Delete Member</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<section class="stats-grid">
    <article class="card stat-card">
        <span class="stat-label">Total Workouts</span>
        <div class="stat-value"><?= (int) $stats['total_workouts'] ?></div>
        <span class="stat-meta"><?= $stats['last_workout_date'] ? 'Last ' . e(format_date($stats['last_workout_date'])) : 'No workouts logged' ?></span>
    </article>

    <article class="card stat-card">
        <span class="stat-label">Training Minutes</span>
        <div class="stat-value"><?= number_format((int) $stats['total_minutes']) ?></div>
        <span class="stat-meta"><?= e(format_duration((int) $stats['total_minutes'])) ?></span>
    </article>

    <article class="card stat-card">
        <span class="stat-label">Exercise Entries</span>
        <div class="stat-value"><?= (int) $totalSets ?></div>
        <span class="stat-meta">Logged sets records</span>
    </article>
</section>

<div class="grid-2 section-spacer">
    <section class="card">
        <div class="card-header">
            <h2 class="section-title">Account &amp; Role Management</h2>
            <p class="muted-text">Assign or update member role permissions securely.</p>
        </div>

        <div class="profile-meta-list">
            <div><strong>Member ID:</strong> #<?= (int) $member['user_id'] ?></div>
            <div><strong>Username:</strong> <?= e($member['username']) ?></div>
            <div><strong>Email:</strong> <?= e($member['email']) ?></div>
            <div><strong>Current Role:</strong> <?= e(ucfirst($member['role'])) ?></div>
            <div><strong>Registered:</strong> <?= e(format_datetime($member['created_at'])) ?></div>
        </div>

        <form method="POST" action="<?= e(url('/admin/members/role')) ?>" class="stack-form" data-confirm="Change role for <?= e($member['username']) ?>?">
            <?= Csrf::field() ?>
            <input type="hidden" name="user_id" value="<?= (int) $member['user_id'] ?>">
            <div class="form-group">
                <label for="role_select" class="form-label">Account Role</label>
                <select id="role_select" name="role" class="form-control">
                    <option value="member" <?= $member['role'] === 'member' ? 'selected' : '' ?>>Member</option>
                    <option value="admin" <?= $member['role'] === 'admin' ? 'selected' : '' ?>>Administrator</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" <?= (int) $member['user_id'] === current_user_id() ? 'title="You cannot demote yourself while signed in"' : '' ?>>
                Update Role
            </button>
        </form>
    </section>

    <section class="card table-card">
        <div class="card-header">
            <h2 class="section-title">Workout Activity</h2>
            <p class="muted-text">Recent sessions logged by this user.</p>
        </div>

        <?php if (empty($workouts)): ?>
            <div class="empty-inline"><p>This member has not logged any workouts yet.</p></div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Duration</th>
                            <th>Exercises</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($workouts as $w): ?>
                            <tr>
                                <td class="nowrap"><strong><?= e(format_date($w['workout_date'])) ?></strong></td>
                                <td class="nowrap"><span class="badge badge-green"><?= (int) $w['duration_minutes'] ?> min</span></td>
                                <td><?= e($w['exercise_names'] ?: (int) $w['exercise_count'] . ' entries') ?></td>
                                <td class="cell-notes"><?= $w['notes'] ? e(mb_strimwidth((string) $w['notes'], 0, 50, '…')) : '—' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
