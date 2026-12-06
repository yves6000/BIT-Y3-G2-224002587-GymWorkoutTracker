<div class="page-header">
    <div>
        <h1 class="page-title">Manage Members</h1>
        <p class="page-subtitle">Add member accounts, inspect training activity, and manage user roles.</p>
    </div>
    <a href="<?= e(url('/admin/members/create')) ?>" class="btn btn-primary">Add Member</a>
</div>

<section class="card filter-card">
    <form method="GET" action="<?= e(url('/admin/members')) ?>" class="filter-form">
        <div class="form-group">
            <label for="q" class="form-label">Search by username or email</label>
            <input type="text" id="q" name="q" class="form-control" placeholder="e.g. yves250 or @gmail.com" value="<?= e($search) ?>">
        </div>

        <div class="form-group">
            <label for="role" class="form-label">Role</label>
            <select id="role" name="role" class="form-control">
                <option value="">All Roles</option>
                <option value="member" <?= $roleFilter === 'member' ? 'selected' : '' ?>>Member</option>
                <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if ($search !== '' || $roleFilter !== ''): ?>
                <a href="<?= e(url('/admin/members')) ?>" class="btn btn-secondary-outline">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="card table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registration Date</th>
                    <th>Workouts</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($members)): ?>
                    <tr>
                        <td colspan="7" class="text-center muted-text">No members matched your search.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($members as $m): ?>
                        <tr>
                            <td>#<?= (int) $m['user_id'] ?></td>
                            <td><strong><?= e($m['username']) ?></strong></td>
                            <td><?= e($m['email']) ?></td>
                            <td>
                                <span class="badge <?= $m['role'] === 'admin' ? 'badge-dark' : 'badge-green' ?>">
                                    <?= e(ucfirst($m['role'])) ?>
                                </span>
                            </td>
                            <td class="nowrap"><?= e(format_date($m['created_at'])) ?></td>
                            <td><?= (int) $m['workout_count'] ?></td>
                            <td class="text-right nowrap">
                                <div class="table-actions">
                                    <a href="<?= e(url('/admin/members/view?id=' . (int) $m['user_id'])) ?>" class="btn btn-sm btn-secondary-outline">View Details</a>
                                    <?php if ((int) $m['user_id'] !== current_user_id()): ?>
                                        <form method="POST" action="<?= e(url('/admin/members/delete')) ?>" class="inline-form" data-confirm="Delete member '<?= e($m['username']) ?>' and all of their logged workouts? This cannot be undone.">
                                            <?= Csrf::field() ?>
                                            <input type="hidden" name="user_id" value="<?= (int) $m['user_id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger-outline">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
