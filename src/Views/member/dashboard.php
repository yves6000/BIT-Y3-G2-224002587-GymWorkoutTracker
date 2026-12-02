<?php
$username = current_user()['username'] ?? 'Member';
$weeklyActual = (int) ($periodCounts['weekly_workouts'] ?? 0);
$monthlyActual = (int) ($periodCounts['monthly_workouts'] ?? 0);
$weeklyTarget = max(1, (int) ($goals['weekly_target'] ?? 4));
$monthlyTarget = max(1, (int) ($goals['monthly_target'] ?? 16));
$weeklyPct = min(100, (int) round(($weeklyActual / $weeklyTarget) * 100));
$monthlyPct = min(100, (int) round(($monthlyActual / $monthlyTarget) * 100));
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Welcome back, <?= e($username) ?></h1>
        <p class="page-subtitle">Here is your live training overview from your workout logs.</p>
    </div>
    <a href="<?= e(url('/workouts/create')) ?>" class="btn btn-primary">+ Quick Log Workout</a>
</div>

<section class="stats-grid" aria-label="Training summary statistics">
    <article class="card stat-card">
        <span class="stat-label">Total Workouts</span>
        <div class="stat-value"><?= (int) $summary['total_workouts'] ?></div>
        <span class="stat-meta">
            <?= $summary['last_workout_date'] ? 'Last logged ' . e(format_date($summary['last_workout_date'])) : 'No workouts logged yet' ?>
        </span>
    </article>

    <article class="card stat-card">
        <span class="stat-label">Total Training Minutes</span>
        <div class="stat-value"><?= number_format((int) $summary['total_minutes']) ?></div>
        <span class="stat-meta">
            <?= $summary['total_workouts'] > 0 ? 'Avg ' . (int) $summary['avg_minutes'] . ' min per session' : '0 minutes recorded' ?>
        </span>
    </article>

    <article class="card stat-card">
        <span class="stat-label">Total Exercise Entries</span>
        <div class="stat-value"><?= (int) $totalExerciseEntries ?></div>
        <span class="stat-meta">Across all logged sessions</span>
    </article>

    <article class="card stat-card stat-card-accent">
        <span class="stat-label">This Month</span>
        <div class="stat-value"><?= $monthlyActual ?></div>
        <span class="stat-meta"><?= $weeklyActual ?> logged this week</span>
    </article>
</section>

<div class="grid-2 dashboard-grid">
    <section class="card">
        <div class="card-header card-header-row">
            <div>
                <h2 class="section-title">Recent Workout Activities</h2>
                <p class="muted-text">Your latest logged training sessions.</p>
            </div>
            <a href="<?= e(url('/workouts')) ?>" class="text-link">View all</a>
        </div>

        <?php if (empty($recentWorkouts)): ?>
            <div class="empty-inline">
                <h3>No workouts logged yet</h3>
                <p>Ready to start? Log your first gym session to see your recent activity here.</p>
                <a href="<?= e(url('/workouts/create')) ?>" class="btn btn-primary btn-sm">Log First Workout</a>
            </div>
        <?php else: ?>
            <div class="activity-list">
                <?php foreach ($recentWorkouts as $w): ?>
                    <a href="<?= e(url('/workouts/view?id=' . (int) $w['workout_id'])) ?>" class="activity-item">
                        <div class="activity-main">
                            <div class="activity-date"><?= e(format_date($w['workout_date'])) ?></div>
                            <div class="activity-exercises">
                                <?= e($w['exercise_names'] ?: 'Workout session') ?>
                            </div>
                            <?php if (!empty($w['notes'])): ?>
                                <div class="activity-notes"><?= e(mb_strimwidth((string) $w['notes'], 0, 85, '…')) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="activity-meta">
                            <span class="badge badge-green"><?= (int) $w['duration_minutes'] ?> min</span>
                            <span class="muted-small"><?= (int) $w['exercise_count'] ?> exercises</span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <div class="stack-col">
        <section class="card">
            <div class="card-header card-header-row">
                <div>
                    <h2 class="section-title">Weekly &amp; Monthly Targets</h2>
                    <p class="muted-text">Measured against your actual database workout count.</p>
                </div>
                <span class="badge badge-neutral">Session Targets</span>
            </div>

            <div class="goal-bars" data-goal-widget>
                <div class="goal-item">
                    <div class="goal-row">
                        <span>Weekly Goal</span>
                        <strong><span data-weekly-actual><?= $weeklyActual ?></span> / <span data-weekly-target-label><?= $weeklyTarget ?></span> workouts (<?= $weeklyPct ?>%)</strong>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill" data-weekly-bar style="width: <?= $weeklyPct ?>%;"></div>
                    </div>
                </div>

                <div class="goal-item">
                    <div class="goal-row">
                        <span>Monthly Goal</span>
                        <strong><span data-monthly-actual><?= $monthlyActual ?></span> / <span data-monthly-target-label><?= $monthlyTarget ?></span> workouts (<?= $monthlyPct ?>%)</strong>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill progress-fill-secondary" data-monthly-bar style="width: <?= $monthlyPct ?>%;"></div>
                    </div>
                </div>
            </div>

            <form method="POST" action="<?= e(url('/goals')) ?>" class="goal-form" id="goalTargetForm">
                <?= Csrf::field() ?>
                <input type="hidden" name="return_to" value="dashboard">
                <div class="goal-inputs">
                    <div class="form-group">
                        <label for="weekly_target" class="form-label">Weekly target</label>
                        <input type="number" id="weekly_target" name="weekly_target" class="form-control" min="1" max="21" value="<?= $weeklyTarget ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="monthly_target" class="form-label">Monthly target</label>
                        <input type="number" id="monthly_target" name="monthly_target" class="form-control" min="1" max="90" value="<?= $monthlyTarget ?>" required>
                    </div>
                </div>
                <div class="goal-form-footer">
                    <button type="submit" class="btn btn-secondary-outline btn-sm">Update Targets</button>
                    <span class="form-hint">Targets persist for your current session &amp; browser (not stored in the 4 core DB tables).</span>
                </div>
            </form>
        </section>

        <section class="card">
            <div class="card-header card-header-row">
                <div>
                    <h2 class="section-title">Progress Overview</h2>
                    <p class="muted-text">Most frequently trained exercises.</p>
                </div>
                <a href="<?= e(url('/progress')) ?>" class="text-link">Full Analytics</a>
            </div>

            <?php if (empty($topExercises)): ?>
                <div class="empty-inline">
                    <p>Log workouts with exercises to unlock frequency and volume statistics.</p>
                </div>
            <?php else: ?>
                <div class="mini-bars">
                    <?php
                    $maxCount = max(1, (int) $topExercises[0]['times_logged']);
                    foreach ($topExercises as $ex):
                        $pct = (int) round(((int) $ex['times_logged'] / $maxCount) * 100);
                    ?>
                        <div class="mini-bar-row">
                            <div class="mini-bar-head">
                                <span><?= e($ex['name']) ?> <span class="muted-small">(<?= e($ex['muscle_group']) ?>)</span></span>
                                <strong><?= (int) $ex['times_logged'] ?>x</strong>
                            </div>
                            <div class="progress-track progress-track-sm">
                                <div class="progress-fill" style="width: <?= $pct ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>
