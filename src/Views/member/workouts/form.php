<?php
$isEdit = $mode === 'edit';
$actionUrl = $isEdit ? url('/workouts/update') : url('/workouts/store');
$workoutDateVal = old('workout_date', $workout['workout_date']);
$durationVal = old('duration_minutes', (string) $workout['duration_minutes']);
$notesVal = old('notes', (string) ($workout['notes'] ?? ''));
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= $isEdit ? 'Edit Workout' : 'Log New Workout' ?></h1>
        <p class="page-subtitle">Record your session details and add one or more exercises with sets, reps, and weight.</p>
    </div>
    <a href="<?= e(url('/workouts')) ?>" class="btn btn-secondary-outline">Back to Workouts</a>
</div>

<form method="POST" action="<?= e($actionUrl) ?>" class="card stack-form" id="workoutForm" data-validate-form>
    <?= Csrf::field() ?>
    <?php if ($isEdit): ?>
        <input type="hidden" name="workout_id" value="<?= (int) $workout['workout_id'] ?>">
    <?php endif; ?>

    <div class="grid-2">
        <div class="form-group">
            <label for="workout_date" class="form-label">Workout Date</label>
            <input type="date" id="workout_date" name="workout_date" class="form-control" required value="<?= e($workoutDateVal) ?>">
        </div>

        <div class="form-group">
            <label for="duration_minutes" class="form-label">Duration (minutes)</label>
            <input type="number" id="duration_minutes" name="duration_minutes" class="form-control" required min="1" max="600" value="<?= e($durationVal) ?>">
        </div>
    </div>

    <div class="form-group">
        <label for="notes" class="form-label">Session Notes (optional)</label>
        <textarea id="notes" name="notes" class="form-control" rows="3" maxlength="2000" placeholder="Energy level, PRs, form cues, or recovery notes..."><?= e($notesVal) ?></textarea>
    </div>

    <div class="workout-exercises-section">
        <div class="section-row">
            <div>
                <h2 class="section-title">Exercises Performed</h2>
                <p class="muted-text">Add or remove exercise rows dynamically. Select an exercise to preview its target muscle group.</p>
            </div>
            <button type="button" id="addExerciseRowBtn" class="btn btn-secondary-outline btn-sm">+ Add Exercise Row</button>
        </div>

        <div id="exerciseRowsContainer" class="exercise-rows">
            <?php foreach ($workoutSets as $index => $row): ?>
                <div class="exercise-row-card" data-exercise-row>
                    <div class="exercise-row-grid">
                        <div class="form-group exercise-select-group">
                            <label class="form-label">Exercise</label>
                            <select name="exercise_id[]" class="form-control exercise-select" required>
                                <option value="">Select an exercise...</option>
                                <?php foreach ($exercises as $ex): ?>
                                    <option value="<?= (int) $ex['exercise_id'] ?>"
                                            data-muscle="<?= e($ex['muscle_group']) ?>"
                                            <?= (int) ($row['exercise_id'] ?? 0) === (int) $ex['exercise_id'] ? 'selected' : '' ?>>
                                        <?= e($ex['name']) ?> (<?= e($ex['muscle_group']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="exercise-preview-hint muted-small" data-exercise-preview></div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Sets</label>
                            <input type="number" name="sets[]" class="form-control" required min="1" max="100" value="<?= (int) ($row['sets'] ?? 3) ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Reps</label>
                            <input type="number" name="reps[]" class="form-control" required min="1" max="500" value="<?= (int) ($row['reps'] ?? 10) ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Weight (kg)</label>
                            <input type="number" name="weight_kg[]" class="form-control" required min="0" max="1000" step="0.5" value="<?= e(number_format((float) ($row['weight_kg'] ?? 0), 2, '.', '')) ?>">
                        </div>

                        <div class="exercise-row-remove">
                            <button type="button" class="btn btn-danger-outline btn-sm remove-exercise-row" title="Remove exercise row">Remove</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <template id="exerciseRowTemplate">
        <div class="exercise-row-card" data-exercise-row>
            <div class="exercise-row-grid">
                <div class="form-group exercise-select-group">
                    <label class="form-label">Exercise</label>
                    <select name="exercise_id[]" class="form-control exercise-select" required>
                        <option value="">Select an exercise...</option>
                        <?php foreach ($exercises as $ex): ?>
                            <option value="<?= (int) $ex['exercise_id'] ?>" data-muscle="<?= e($ex['muscle_group']) ?>">
                                <?= e($ex['name']) ?> (<?= e($ex['muscle_group']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="exercise-preview-hint muted-small" data-exercise-preview></div>
                </div>

                <div class="form-group">
                    <label class="form-label">Sets</label>
                    <input type="number" name="sets[]" class="form-control" required min="1" max="100" value="3">
                </div>

                <div class="form-group">
                    <label class="form-label">Reps</label>
                    <input type="number" name="reps[]" class="form-control" required min="1" max="500" value="10">
                </div>

                <div class="form-group">
                    <label class="form-label">Weight (kg)</label>
                    <input type="number" name="weight_kg[]" class="form-control" required min="0" max="1000" step="0.5" value="20.00">
                </div>

                <div class="exercise-row-remove">
                    <button type="button" class="btn btn-danger-outline btn-sm remove-exercise-row" title="Remove exercise row">Remove</button>
                </div>
            </div>
        </div>
    </template>

    <div class="form-actions-bar">
        <a href="<?= e(url('/workouts')) ?>" class="btn btn-secondary-outline">Cancel</a>
        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save Workout Changes' : 'Save Workout' ?></button>
    </div>
</form>
