<?php
$isEdit = $mode === 'edit';
$actionUrl = $isEdit ? url('/admin/exercises/update') : url('/admin/exercises/store');
$nameVal = old('name', $exercise['name']);
$groupVal = old('muscle_group', $exercise['muscle_group']);
$descVal = old('description', $exercise['description']);
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= $isEdit ? 'Edit Exercise' : 'Add New Exercise' ?></h1>
        <p class="page-subtitle">Define the exercise name, primary muscle group, and clear execution guidance.</p>
    </div>
    <a href="<?= e(url('/admin/exercises')) ?>" class="btn btn-secondary-outline">Back to Exercises</a>
</div>

<form method="POST" action="<?= e($actionUrl) ?>" class="card stack-form form-narrow" data-validate-form>
    <?= Csrf::field() ?>
    <?php if ($isEdit): ?>
        <input type="hidden" name="exercise_id" value="<?= (int) $exercise['exercise_id'] ?>">
    <?php endif; ?>

    <div class="form-group">
        <label for="name" class="form-label">Exercise Name</label>
        <input type="text" id="name" name="name" class="form-control" required maxlength="100" placeholder="e.g. Bulgarian Split Squat" value="<?= e($nameVal) ?>">
    </div>

    <div class="form-group">
        <label for="muscle_group" class="form-label">Muscle Group</label>
        <input type="text" id="muscle_group" name="muscle_group" list="muscleGroupSuggestions" class="form-control" required maxlength="60" placeholder="e.g. Legs" value="<?= e($groupVal) ?>">
        <datalist id="muscleGroupSuggestions">
            <?php foreach ($suggestedGroups as $g): ?>
                <option value="<?= e($g) ?>"></option>
            <?php endforeach; ?>
        </datalist>
    </div>

    <div class="form-group">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" class="form-control" rows="4" required placeholder="Describe primary muscles worked and proper technique..."><?= e($descVal) ?></textarea>
    </div>

    <div class="form-actions-bar">
        <a href="<?= e(url('/admin/exercises')) ?>" class="btn btn-secondary-outline">Cancel</a>
        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Update Exercise' : 'Create Exercise' ?></button>
    </div>
</form>
