<?php
declare(strict_types=1);

/**
 * Administrator Controller
 */
final class AdminController
{
    public function dashboard(): void
    {
        require_role('admin');

        $totalMembers = User::countByRole('member');
        $totalAdmins = User::countByRole('admin');
        $totalExercises = Exercise::countAll();
        $totalWorkouts = Workout::countAll();
        $recentWorkouts = Workout::getRecentGlobal(8);
        $recentMembers = User::getRecentUsers(6, 'member');

        View::render('admin/dashboard', [
            'pageTitle' => 'Admin Dashboard',
            'totalMembers' => $totalMembers,
            'totalAdmins' => $totalAdmins,
            'totalExercises' => $totalExercises,
            'totalWorkouts' => $totalWorkouts,
            'recentWorkouts' => $recentWorkouts,
            'recentMembers' => $recentMembers,
        ], 'app');
    }

    public function exercises(): void
    {
        require_role('admin');

        $search = trim((string) ($_GET['q'] ?? ''));
        $muscleGroup = trim((string) ($_GET['muscle_group'] ?? ''));

        $exercises = Exercise::getAll($search, $muscleGroup);
        $muscleGroups = Exercise::getMuscleGroups();

        View::render('admin/exercises/index', [
            'pageTitle' => 'Manage Exercises',
            'exercises' => $exercises,
            'muscleGroups' => $muscleGroups,
            'search' => $search,
            'selectedGroup' => $muscleGroup,
        ], 'app');
    }

    public function createExercise(): void
    {
        require_role('admin');

        View::render('admin/exercises/form', [
            'pageTitle' => 'Add Exercise',
            'mode' => 'create',
            'exercise' => [
                'exercise_id' => 0,
                'name' => '',
                'muscle_group' => '',
                'description' => '',
            ],
            'suggestedGroups' => ['Chest', 'Back', 'Legs', 'Shoulders', 'Arms', 'Core', 'Cardio', 'Full Body'],
        ], 'app');
        clear_old();
    }

    public function storeExercise(): void
    {
        require_role('admin');
        Csrf::verifyOrAbort();

        $name = trim((string) ($_POST['name'] ?? ''));
        $muscleGroup = trim((string) ($_POST['muscle_group'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        set_old([
            'name' => $name,
            'muscle_group' => $muscleGroup,
            'description' => $description,
        ]);

        $errors = $this->validateExerciseInput($name, $muscleGroup, $description);

        if (empty($errors) && Exercise::existsByName($name)) {
            $errors[] = 'An exercise with this name already exists.';
        }

        if (!empty($errors)) {
            set_flash('error', implode(' ', $errors));
            redirect('/admin/exercises/create');
        }

        Exercise::create($name, $muscleGroup, $description);
        clear_old();
        set_flash('success', 'Exercise "' . $name . '" added to the library.');
        redirect('/admin/exercises');
    }

    public function editExercise(): void
    {
        require_role('admin');

        $exerciseId = (int) ($_GET['id'] ?? 0);
        $exercise = Exercise::findById($exerciseId);

        if (!$exercise) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Exercise Not Found'], 'app');
            return;
        }

        View::render('admin/exercises/form', [
            'pageTitle' => 'Edit Exercise',
            'mode' => 'edit',
            'exercise' => $exercise,
            'suggestedGroups' => ['Chest', 'Back', 'Legs', 'Shoulders', 'Arms', 'Core', 'Cardio', 'Full Body'],
        ], 'app');
        clear_old();
    }

    public function updateExercise(): void
    {
        require_role('admin');
        Csrf::verifyOrAbort();

        $exerciseId = (int) ($_POST['exercise_id'] ?? 0);
        $existing = Exercise::findById($exerciseId);
        if (!$existing) {
            set_flash('error', 'Exercise not found.');
            redirect('/admin/exercises');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $muscleGroup = trim((string) ($_POST['muscle_group'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        set_old([
            'name' => $name,
            'muscle_group' => $muscleGroup,
            'description' => $description,
        ]);

        $errors = $this->validateExerciseInput($name, $muscleGroup, $description);

        if (empty($errors) && Exercise::existsByName($name, $exerciseId)) {
            $errors[] = 'Another exercise already uses that name.';
        }

        if (!empty($errors)) {
            set_flash('error', implode(' ', $errors));
            redirect('/admin/exercises/edit?id=' . $exerciseId);
        }

        Exercise::update($exerciseId, $name, $muscleGroup, $description);
        clear_old();
        set_flash('success', 'Exercise updated successfully.');
        redirect('/admin/exercises');
    }

    public function deleteExercise(): void
    {
        require_role('admin');
        Csrf::verifyOrAbort();

        $exerciseId = (int) ($_POST['exercise_id'] ?? 0);
        $exercise = Exercise::findById($exerciseId);

        if (!$exercise) {
            set_flash('error', 'Exercise not found.');
            redirect('/admin/exercises');
        }

        if (Exercise::isUsedInWorkouts($exerciseId)) {
            set_flash(
                'error',
                'Cannot delete "' . $exercise['name'] . '" because it is referenced in member workout logs.'
            );
            redirect('/admin/exercises');
        }

        Exercise::delete($exerciseId);
        set_flash('success', 'Exercise "' . $exercise['name'] . '" deleted.');
        redirect('/admin/exercises');
    }

    public function members(): void
    {
        require_role('admin');

        $search = trim((string) ($_GET['q'] ?? ''));
        $roleFilter = trim((string) ($_GET['role'] ?? ''));
        $members = User::getAllUsers($search, $roleFilter !== '' ? $roleFilter : null);

        View::render('admin/members/index', [
            'pageTitle' => 'Manage Members',
            'members' => $members,
            'search' => $search,
            'roleFilter' => $roleFilter,
        ], 'app');
    }

    public function createMember(): void
    {
        require_role('admin');

        View::render('admin/members/form', [
            'pageTitle' => 'Add Member',
        ], 'app');
        clear_old();
    }

    public function storeMember(): void
    {
        require_role('admin');
        Csrf::verifyOrAbort();

        $username = trim((string) ($_POST['username'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        set_old(['username' => $username, 'email' => $email]);

        $errors = [];
        if ($username === '' || !preg_match('/^[a-zA-Z0-9_.-]{3,30}$/', $username)) {
            $errors[] = 'Username must be 3-30 characters and contain only letters, numbers, dots, underscores, or hyphens.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
            $errors[] = 'Please provide a valid email address.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }
        if ($password !== $confirmPassword) {
            $errors[] = 'Password confirmation does not match.';
        }
        if (empty($errors)) {
            if (User::existsUsername($username)) {
                $errors[] = 'That username is already taken.';
            }
            if (User::existsEmail($email)) {
                $errors[] = 'An account with that email address already exists.';
            }
        }

        if (!empty($errors)) {
            set_flash('error', implode(' ', $errors));
            redirect('/admin/members/create');
        }

        User::create($username, $email, password_hash($password, PASSWORD_DEFAULT), 'member');
        clear_old();
        set_flash('success', 'Member account for ' . $username . ' created successfully.');
        redirect('/admin/members');
    }

    public function viewMember(): void
    {
        require_role('admin');

        $memberId = (int) ($_GET['id'] ?? 0);
        $member = User::findById($memberId);

        if (!$member) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Member Not Found'], 'app');
            return;
        }

        $stats = Workout::getSummaryStatsByUser($memberId);
        $totalSets = WorkoutSet::countByUser($memberId);
        $workouts = Workout::getByMemberForAdmin($memberId, 20);

        View::render('admin/members/show', [
            'pageTitle' => 'Member Details',
            'member' => $member,
            'stats' => $stats,
            'totalSets' => $totalSets,
            'workouts' => $workouts,
        ], 'app');
    }

    public function updateRole(): void
    {
        require_role('admin');
        Csrf::verifyOrAbort();

        $targetUserId = (int) ($_POST['user_id'] ?? 0);
        $newRole = trim((string) ($_POST['role'] ?? ''));

        if (!in_array($newRole, ['member', 'admin'], true)) {
            set_flash('error', 'Invalid role specified.');
            redirect('/admin/members');
        }

        $targetUser = User::findById($targetUserId);
        if (!$targetUser) {
            set_flash('error', 'User not found.');
            redirect('/admin/members');
        }

        if ($targetUserId === current_user_id() && $newRole !== 'admin') {
            set_flash('error', 'You cannot remove your own administrator role while signed in.');
            redirect('/admin/members/view?id=' . $targetUserId);
        }

        User::updateRole($targetUserId, $newRole);
        set_flash('success', 'Updated role for ' . $targetUser['username'] . ' to ' . ucfirst($newRole) . '.');
        redirect('/admin/members/view?id=' . $targetUserId);
    }

    public function deleteMember(): void
    {
        require_role('admin');
        Csrf::verifyOrAbort();

        $targetUserId = (int) ($_POST['user_id'] ?? 0);
        $targetUser = User::findById($targetUserId);

        if (!$targetUser) {
            set_flash('error', 'Member not found.');
            redirect('/admin/members');
        }

        if ($targetUserId === current_user_id()) {
            set_flash('error', 'You cannot delete your own administrator account while signed in.');
            redirect('/admin/members/view?id=' . $targetUserId);
        }

        if ($targetUser['role'] === 'admin' && User::countByRole('admin') <= 1) {
            set_flash('error', 'Cannot delete the last remaining administrator account.');
            redirect('/admin/members/view?id=' . $targetUserId);
        }

        $deleted = User::deleteById($targetUserId);
        if (!$deleted) {
            set_flash('error', 'Unable to delete member account.');
        } else {
            set_flash('success', 'Member "' . $targetUser['username'] . '" and their workout history were deleted.');
        }

        redirect('/admin/members');
    }

    private function validateExerciseInput(string $name, string $muscleGroup, string $description): array
    {
        $errors = [];
        if ($name === '' || strlen($name) > 100) {
            $errors[] = 'Exercise name is required (max 100 characters).';
        }
        if ($muscleGroup === '' || strlen($muscleGroup) > 60) {
            $errors[] = 'Muscle group is required (max 60 characters).';
        }
        if ($description === '') {
            $errors[] = 'Description is required.';
        }
        return $errors;
    }
}
