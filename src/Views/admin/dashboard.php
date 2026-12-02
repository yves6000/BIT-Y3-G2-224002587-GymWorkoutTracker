<div class="page-header">
    <div>
        <h1 class="page-title">Administrator Dashboard</h1>
        <p class="page-subtitle">Platform overview across registered members, exercises, and logged workouts.</p>
    </div>
    <div class="btn-row">
        <a href="<?= e(url('/admin/exercises/create')) ?>" class="btn btn-primary">+ Add Exercise</a>
        <a href="<?= e(url('/admin/members')) ?>" class="btn btn-secondary-outline">Manage Members</a>
    </div>
</div>

<section class="stats-grid">
    <article class="card stat-card">
        <span class="stat-label">Registered Members</span>
        <div class="stat-value"><?= (int) $totalMembers ?></div>
        <span class="stat-meta"><?= (int) $totalAdmins ?> administrator account<?= $totalAdmins === 1 ? '' : 's' ?></span>
    </article>

    <article class="card stat-card">
        <span class="stat-label">Exercise Library</span>
        <div class="stat-value"><?= (int) $totalExercises ?></div>
        <span class="stat-meta">Available movements</span>
    </article>

    <article class="card stat-card stat-card-accent">
        <span class="stat-label">Total Logged Workouts</span>
        <div class="stat-value"><?= (int) $totalWorkouts ?></div>
        <span class="stat-meta">Recorded across all members</span>
    </article>
</section>

<div class="grid-2 section-spacer">
    <section class="card table-card">
        <div class="card-header card-header-row">
            <div>
                <h2 class="section-title">Recent Workout Activity</h2>
                <p class="muted-text">Latest training sessions across the platform.</p>
            </div>
        </div>

        <?php if (empty($recentWorkouts)): ?>
            <div class="empty-inline"><p>No workout activity recorded yet.</p></div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Date</th>
                            <th>Duration</th>
                            <th>Exercises</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentWorkouts as $w): ?>
                            <tr>
                                <td>
                                    <a href="<?= e(url('/admin/members/view?id=' . (int) $w['user_id'])) ?>" class="text-link">
                                        <?= e($w['username']) ?>
                                    </a>
                                </td>
                                <td class="nowrap"><?= e(format_date($w['workout_date'])) ?></td>
                                <td><span class="badge badge-green"><?= (int) $w['duration_minutes'] ?> min</span></td>
                                <td><?= (int) $w['exercise_count'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="card table-card">
        <div class="card-header card-header-row">
            <div>
                <h2 class="section-title">Recently Registered Members</h2>
                <p class="muted-text">Newest member accounts.</p>
            </div>
            <a href="<?= e(url('/admin/members')) ?>" class="text-link">View all</a>
        </div>

        <?php if (empty($recentMembers)): ?>
            <div class="empty-inline"><p>No registered members yet.</p></div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentMembers as $m): ?>
                            <tr>
                                <td>#<?= (int) $m['user_id'] ?></td>
                                <td>
                                    <a href="<?= e(url('/admin/members/view?id=' . (int) $m['user_id'])) ?>" class="text-link">
                                        <?= e($m['username']) ?>
                                    </a>
                                </td>
                                <td><?= e($m['email']) ?></td>
                                <td class="nowrap"><?= e(format_date($m['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
