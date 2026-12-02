<?php
$totalSets = 0;
$totalReps = 0;
$totalVolume = 0.0;
foreach ($sets as $s) {
    $totalSets += (int) $s['sets'];
    $totalReps += ((int) $s['sets'] * (int) $s['reps']);
    $totalVolume += ((int) $s['sets'] * (int) $s['reps'] * (float) $s['weight_kg']);
}
?>

<div class="page-header">
    <div>
        <span class="badge badge-green">Workout #<?= (int) $workout['workout_id'] ?></span>
        <h1 class="page-title"><?= e(format_date($workout['workout_date'])) ?></h1>
        <p class="page-subtitle">Logged session details and exercise breakdown.</p>
    </div>
    <div class="btn-row">
        <a href="<?= e(url('/workouts')) ?>" class="btn btn-secondary-outline">All Workouts</a>
        <a href="<?= e(url('/workouts/edit?id=' . (int) $workout['workout_id'])) ?>" class="btn btn-primary">Edit Workout</a>
        <form method="POST" action="<?= e(url('/workouts/delete')) ?>" class="inline-form" data-confirm="Delete this workout permanently?">
            <?= Csrf::field() ?>
            <input type="hidden" name="workout_id" value="<?= (int) $workout['workout_id'] ?>">
            <button type="submit" class="btn btn-danger-outline">Delete</button>
        </form>
    </div>
</div>

<section class="stats-grid">
    <article class="card stat-card">
        <span class="stat-label">Duration</span>
        <div class="stat-value"><?= (int) $workout['duration_minutes'] ?> min</div>
        <span class="stat-meta"><?= e(format_duration((int) $workout['duration_minutes'])) ?></span>
    </article>
    <article class="card stat-card">
        <span class="stat-label">Exercises</span>
        <div class="stat-value"><?= count($sets) ?></div>
        <span class="stat-meta">Distinct entries</span>
    </article>
    <article class="card stat-card">
        <span class="stat-label">Total Sets / Reps</span>
        <div class="stat-value"><?= $totalSets ?></div>
        <span class="stat-meta"><?= $totalReps ?> total repetitions</span>
    </article>
    <article class="card stat-card stat-card-accent">
        <span class="stat-label">Total Volume</span>
        <div class="stat-value"><?= number_format($totalVolume, 1) ?></div>
        <span class="stat-meta">kg lifted</span>
    </article>
</section>

<?php if (!empty($workout['notes'])): ?>
    <section class="card section-spacer">
        <h2 class="section-title">Session Notes</h2>
        <p class="body-copy"><?= nl2br(e($workout['notes'])) ?></p>
    </section>
<?php endif; ?>

<section class="card table-card section-spacer">
    <div class="card-header">
        <h2 class="section-title">Exercise Breakdown</h2>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Exercise</th>
                    <th>Muscle Group</th>
                    <th>Sets</th>
                    <th>Reps</th>
                    <th>Weight (kg)</th>
                    <th>Volume (kg)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sets as $s):
                    $rowVol = (int) $s['sets'] * (int) $s['reps'] * (float) $s['weight_kg'];
                ?>
                    <tr>
                        <td>
                            <button type="button" class="link-btn" data-exercise-modal="<?= (int) $s['exercise_id'] ?>">
                                <?= e($s['exercise_name']) ?>
                            </button>
                        </td>
                        <td><span class="badge badge-green"><?= e($s['muscle_group']) ?></span></td>
                        <td><?= (int) $s['sets'] ?></td>
                        <td><?= (int) $s['reps'] ?></td>
                        <td><?= number_format((float) $s['weight_kg'], 2) ?> kg</td>
                        <td><strong><?= number_format($rowVol, 1) ?> kg</strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
