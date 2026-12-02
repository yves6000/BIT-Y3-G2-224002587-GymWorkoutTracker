<div class="page-header">
    <div>
        <h1 class="page-title">Exercise Library</h1>
        <p class="page-subtitle">Browse exercises by muscle group, search movements, and inspect form descriptions.</p>
    </div>
    <a href="<?= e(url('/workouts/create')) ?>" class="btn btn-primary">+ Log Workout</a>
</div>

<section class="card filter-card">
    <form method="GET" action="<?= e(url('/exercises')) ?>" class="filter-form" id="exerciseFilterForm" data-live-exercises="member">
        <div class="form-group">
            <label for="exerciseSearchInput" class="form-label">Search exercises</label>
            <input type="text" id="exerciseSearchInput" name="q" class="form-control" placeholder="Search by name, muscle, or keyword..." value="<?= e($search) ?>">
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
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if ($search !== '' || $selectedGroup !== ''): ?>
                <a href="<?= e(url('/exercises')) ?>" class="btn btn-secondary-outline">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<div id="exerciseCountBar" class="results-meta">
    Showing <strong id="exerciseVisibleCount"><?= count($exercises) ?></strong> exercise<?= count($exercises) === 1 ? '' : 's' ?>
</div>

<section id="exerciseGrid" class="cards-grid">
    <?php if (empty($exercises)): ?>
        <div class="card empty-state-card grid-span-all">
            <h3>No exercises match your filters</h3>
            <p class="muted-text">Try clearing your search or selecting a different muscle group.</p>
        </div>
    <?php else: ?>
        <?php foreach ($exercises as $ex): ?>
            <article class="card exercise-card">
                <div class="exercise-card-top">
                    <span class="badge badge-green"><?= e($ex['muscle_group']) ?></span>
                </div>
                <h3 class="card-title"><?= e($ex['name']) ?></h3>
                <p class="card-desc"><?= e($ex['description']) ?></p>
                <div class="exercise-card-footer">
                    <button type="button" class="btn btn-sm btn-secondary-outline" data-exercise-modal="<?= (int) $ex['exercise_id'] ?>">
                        View Details
                    </button>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
