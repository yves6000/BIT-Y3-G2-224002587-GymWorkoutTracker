<div class="page-header">
    <div>
        <h1 class="page-title">Manage Exercises</h1>
        <p class="page-subtitle">Add, update, search, filter, and maintain the gym exercise catalog.</p>
    </div>
    <a href="<?= e(url('/admin/exercises/create')) ?>" class="btn btn-primary">+ Add Exercise</a>
</div>

<section class="card filter-card">
    <form method="GET" action="<?= e(url('/admin/exercises')) ?>" class="filter-form" id="adminExerciseFilterForm" data-live-exercises="admin">
        <div class="form-group">
            <label for="exerciseSearchInput" class="form-label">Search exercises</label>
            <input type="text" id="exerciseSearchInput" name="q" class="form-control" placeholder="Search by name, muscle, or description..." value="<?= e($search) ?>">
        </div>

        <div class="form-group">
            <label for="exerciseMuscleFilter" class="form-label">Muscle Group</label>
            <select id="exerciseMuscleFilter" name="muscle_group" class="form-control">
                <option value="">All Muscle Groups</option>
                <?php foreach ($muscleGroups as $group): ?>
                    <option value="<?= e($group) ?>" <?= $selectedGroup === $group ? 'selected' : '' ?>>
                        <?= e($group) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Filter</button>
            <?php if ($search !== '' || $selectedGroup !== ''): ?>
                <a href="<?= e(url('/admin/exercises')) ?>" class="btn btn-secondary-outline">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<div id="exerciseCountBar" class="results-meta">
    Showing <strong id="exerciseVisibleCount"><?= count($exercises) ?></strong> exercise<?= count($exercises) === 1 ? '' : 's' ?>
</div>

<section class="card table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Exercise Name</th>
                    <th>Muscle Group</th>
                    <th>Description</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="adminExerciseTableBody">
                <?php if (empty($exercises)): ?>
                    <tr>
                        <td colspan="5" class="text-center muted-text">No exercises found matching your criteria.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($exercises as $ex): ?>
                        <tr>
                            <td>#<?= (int) $ex['exercise_id'] ?></td>
                            <td><strong><?= e($ex['name']) ?></strong></td>
                            <td><span class="badge badge-green"><?= e($ex['muscle_group']) ?></span></td>
                            <td class="cell-notes"><?= e(mb_strimwidth((string) $ex['description'], 0, 95, '…')) ?></td>
                            <td class="text-right nowrap">
                                <div class="table-actions">
                                    <a href="<?= e(url('/admin/exercises/edit?id=' . (int) $ex['exercise_id'])) ?>" class="btn btn-sm btn-secondary-outline">Edit</a>
                                    <form method="POST" action="<?= e(url('/admin/exercises/delete')) ?>" class="inline-form" data-confirm="Delete exercise '<?= e($ex['name']) ?>'? Exercises already used in member workouts cannot be deleted.">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="exercise_id" value="<?= (int) $ex['exercise_id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger-outline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
