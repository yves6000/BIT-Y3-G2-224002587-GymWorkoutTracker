<?php
$weeklyActual = (int) ($periodCounts['weekly_workouts'] ?? 0);
$monthlyActual = (int) ($periodCounts['monthly_workouts'] ?? 0);
$weeklyTarget = max(1, (int) ($goals['weekly_target'] ?? 4));
$monthlyTarget = max(1, (int) ($goals['monthly_target'] ?? 16));
$weeklyPct = min(100, (int) round(($weeklyActual / $weeklyTarget) * 100));
$monthlyPct = min(100, (int) round(($monthlyActual / $monthlyTarget) * 100));
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Training Progress &amp; Analytics</h1>
        <p class="page-subtitle">Real SQL aggregate metrics computed strictly from your recorded workout logs.</p>
    </div>
    <a href="<?= e(url('/workouts/create')) ?>" class="btn btn-primary">+ Log Workout</a>
</div>

<section class="stats-grid">
    <article class="card stat-card">
        <span class="stat-label">Total Workouts</span>
        <div class="stat-value"><?= (int) $summary['total_workouts'] ?></div>
        <span class="stat-meta"><?= $summary['first_workout_date'] ? 'Since ' . e(format_date($summary['first_workout_date'])) : 'No sessions yet' ?></span>
    </article>

    <article class="card stat-card">
        <span class="stat-label">Training Minutes</span>
        <div class="stat-value"><?= number_format((int) $summary['total_minutes']) ?></div>
        <span class="stat-meta"><?= e(format_duration((int) $summary['total_minutes'])) ?> total time</span>
    </article>

    <article class="card stat-card">
        <span class="stat-label">Exercise Entries</span>
        <div class="stat-value"><?= (int) $totalExerciseEntries ?></div>
        <span class="stat-meta">Logged across all workouts</span>
    </article>

    <article class="card stat-card stat-card-accent">
        <span class="stat-label">Workout Frequency</span>
        <div class="stat-value"><?= number_format((float) $frequencyPerWeek, 1) ?></div>
        <span class="stat-meta">Average workouts / week</span>
    </article>
</section>

<div class="grid-2 section-spacer">
    <section class="card">
        <div class="card-header card-header-row">
            <div>
                <h2 class="section-title">Weekly &amp; Monthly Goals</h2>
                <p class="muted-text">Progress calculated from your actual logged sessions.</p>
            </div>
            <span class="badge badge-neutral">Session Targets</span>
        </div>

        <div class="goal-bars" data-goal-widget>
            <div class="goal-item">
                <div class="goal-row">
                    <span>This Week</span>
                    <strong><span data-weekly-actual><?= $weeklyActual ?></span> / <span data-weekly-target-label><?= $weeklyTarget ?></span> workouts (<?= $weeklyPct ?>%)</strong>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" data-weekly-bar style="width: <?= $weeklyPct ?>%;"></div>
                </div>
            </div>
            <div class="goal-item">
                <div class="goal-row">
                    <span>This Month</span>
                    <strong><span data-monthly-actual><?= $monthlyActual ?></span> / <span data-monthly-target-label><?= $monthlyTarget ?></span> workouts (<?= $monthlyPct ?>%)</strong>
                </div>
                <div class="progress-track">
                    <div class="progress-fill progress-fill-secondary" data-monthly-bar style="width: <?= $monthlyPct ?>%;"></div>
                </div>
            </div>
        </div>

        <form method="POST" action="<?= e(url('/goals')) ?>" class="goal-form" id="goalTargetForm">
            <?= Csrf::field() ?>
            <input type="hidden" name="return_to" value="progress">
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
                <span class="form-hint">Stored in your current session &amp; browser.</span>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <h2 class="section-title">Frequently Recorded Exercises</h2>
            <p class="muted-text">Top movements ranked by number of times logged.</p>
        </div>

        <?php if (empty($topExercises)): ?>
            <div class="empty-inline">
                <p>No exercise records yet. Log a workout to see your most frequent exercises.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Exercise</th>
                            <th>Muscle</th>
                            <th>Logged</th>
                            <th>Max Weight</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topExercises as $ex): ?>
                            <tr>
                                <td><strong><?= e($ex['name']) ?></strong></td>
                                <td><span class="badge badge-green"><?= e($ex['muscle_group']) ?></span></td>
                                <td><?= (int) $ex['times_logged'] ?>x (<?= (int) $ex['total_sets'] ?> sets)</td>
                                <td><?= number_format((float) $ex['max_weight_kg'], 1) ?> kg</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<section class="card table-card section-spacer">
    <div class="card-header">
        <h2 class="section-title">Monthly Statistics</h2>
        <p class="muted-text">Workouts, duration, exercise entries, and total lifted volume per month.</p>
    </div>

    <?php if (empty($monthlyStats)): ?>
        <div class="empty-inline">
            <p>Monthly breakdowns will appear once you log your first workout.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Workouts</th>
                        <th>Training Minutes</th>
                        <th>Exercise Entries</th>
                        <th>Total Volume</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($monthlyStats as $m): ?>
                        <tr>
                            <td><strong><?= e($m['month_label']) ?></strong></td>
                            <td><span class="badge badge-green"><?= (int) $m['workout_count'] ?></span></td>
                            <td><?= number_format((int) $m['total_minutes']) ?> min</td>
                            <td><?= (int) $m['exercise_entries'] ?></td>
                            <td><?= number_format((float) $m['total_volume'], 1) ?> kg</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="card table-card section-spacer">
    <div class="card-header">
        <h2 class="section-title">Complete Workout History</h2>
        <p class="muted-text">Chronological record of all your completed sessions.</p>
    </div>

    <?php if (empty($workoutHistory)): ?>
        <div class="empty-inline">
            <p>No workout history available yet.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Exercises</th>
                        <th>Duration</th>
                        <th>Sets</th>
                        <th>Volume</th>
                        <th class="text-right">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($workoutHistory as $w): ?>
                        <tr>
                            <td class="nowrap"><strong><?= e(format_date($w['workout_date'])) ?></strong></td>
                            <td><?= e($w['exercise_names'] ?: 'Workout session') ?></td>
                            <td class="nowrap"><?= (int) $w['duration_minutes'] ?> min</td>
                            <td class="nowrap"><?= (int) $w['total_sets'] ?></td>
                            <td class="nowrap"><?= number_format((float) $w['total_volume'], 1) ?> kg</td>
                            <td class="text-right">
                                <a href="<?= e(url('/workouts/view?id=' . (int) $w['workout_id'])) ?>" class="btn btn-sm btn-secondary-outline">Inspect</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
