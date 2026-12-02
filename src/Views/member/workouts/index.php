<div class="page-header">
    <div>
        <h1 class="page-title">My Workouts</h1>
        <p class="page-subtitle">Search, filter, review, and manage your personal workout logs.</p>
    </div>
    <a href="<?= e(url('/workouts/create')) ?>" class="btn btn-primary">+ Log New Workout</a>
</div>

<section class="card filter-card">
    <form method="GET" action="<?= e(url('/workouts')) ?>" class="filter-form">
        <div class="form-group">
            <label for="q" class="form-label">Search notes or exercises</label>
            <input type="text" id="q" name="q" class="form-control" placeholder="e.g. Bench Press, Squat, Push day..." value="<?= e($search) ?>">
        </div>
        <div class="form-group">
            <label for="date_from" class="form-label">From date</label>
            <input type="date" id="date_from" name="date_from" class="form-control" value="<?= e($dateFrom) ?>">
        </div>
        <div class="form-group">
            <label for="date_to" class="form-label">To date</label>
            <input type="date" id="date_to" name="date_to" class="form-control" value="<?= e($dateTo) ?>">
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Filter</button>
            <?php if ($search !== '' || $dateFrom !== '' || $dateTo !== ''): ?>
                <a href="<?= e(url('/workouts')) ?>" class="btn btn-secondary-outline">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<?php if (empty($workouts)): ?>
    <section class="card empty-state-card">
        <h3>No matching workouts found</h3>
        <p class="muted-text">
            <?= ($search !== '' || $dateFrom !== '' || $dateTo !== '')
                ? 'Try adjusting your search keywords or date range.'
                : 'You have not logged any workouts yet. Click below to record your first session.' ?>
        </p>
        <a href="<?= e(url('/workouts/create')) ?>" class="btn btn-primary">Log Your First Workout</a>
    </section>
<?php else: ?>
    <section class="card table-card">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Exercises</th>
                        <th>Duration</th>
                        <th>Total Sets</th>
                        <th>Volume</th>
                        <th>Notes</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($workouts as $w): ?>
                        <tr>
                            <td class="nowrap"><strong><?= e(format_date($w['workout_date'])) ?></strong></td>
                            <td>
                                <div class="cell-primary"><?= e($w['exercise_names'] ?: 'No exercises') ?></div>
                                <div class="muted-small"><?= (int) $w['exercise_count'] ?> exercise entries</div>
                            </td>
                            <td class="nowrap"><span class="badge badge-green"><?= (int) $w['duration_minutes'] ?> min</span></td>
                            <td class="nowrap"><?= (int) $w['total_sets'] ?> sets</td>
                            <td class="nowrap"><?= number_format((float) $w['total_volume'], 1) ?> kg</td>
                            <td class="cell-notes"><?= $w['notes'] ? e(mb_strimwidth((string) $w['notes'], 0, 60, '…')) : '<span class="muted-small">—</span>' ?></td>
                            <td class="text-right nowrap">
                                <div class="table-actions">
                                    <a href="<?= e(url('/workouts/view?id=' . (int) $w['workout_id'])) ?>" class="btn btn-sm btn-secondary-outline">View</a>
                                    <a href="<?= e(url('/workouts/edit?id=' . (int) $w['workout_id'])) ?>" class="btn btn-sm btn-secondary-outline">Edit</a>
                                    <form method="POST" action="<?= e(url('/workouts/delete')) ?>" class="inline-form" data-confirm="Delete this workout from <?= e(format_date($w['workout_date'])) ?>? This cannot be undone.">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="workout_id" value="<?= (int) $w['workout_id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger-outline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif; ?>
