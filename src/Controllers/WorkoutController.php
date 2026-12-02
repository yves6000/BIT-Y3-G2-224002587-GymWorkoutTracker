<?php
declare(strict_types=1);

/**
 * Member Workouts Controller (Full CRUD with DB Transactions)
 */
final class WorkoutController
{
    public function index(): void
    {
        require_role('member');

        $userId = current_user_id();
        $search = trim((string) ($_GET['q'] ?? ''));
        $dateFrom = trim((string) ($_GET['date_from'] ?? ''));
        $dateTo = trim((string) ($_GET['date_to'] ?? ''));

        if ($dateFrom !== '' && !$this->isValidDate($dateFrom)) {
            $dateFrom = '';
        }
        if ($dateTo !== '' && !$this->isValidDate($dateTo)) {
            $dateTo = '';
        }

        $workouts = Workout::getByUser($userId, $search, $dateFrom, $dateTo);

        View::render('member/workouts/index', [
            'pageTitle' => 'My Workouts',
            'workouts' => $workouts,
            'search' => $search,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ], 'app');
    }

    public function create(): void
    {
        require_role('member');

        $exercises = Exercise::getAll();

        View::render('member/workouts/form', [
            'pageTitle' => 'Log Workout',
            'mode' => 'create',
            'workout' => [
                'workout_id' => 0,
                'workout_date' => date('Y-m-d'),
                'duration_minutes' => 45,
                'notes' => '',
            ],
            'workoutSets' => [
                ['exercise_id' => '', 'sets' => 3, 'reps' => 10, 'weight_kg' => '20.00'],
            ],
            'exercises' => $exercises,
        ], 'app');
        clear_old();
    }

    public function store(): void
    {
        require_role('member');
        Csrf::verifyOrAbort();

        $userId = current_user_id();
        [$valid, $data, $errors] = $this->validateWorkoutInput($_POST);

        if (!$valid) {
            set_old([
                'workout_date' => $data['workout_date'],
                'duration_minutes' => (string) $data['duration_minutes'],
                'notes' => $data['notes'],
            ]);
            set_flash('error', implode(' ', $errors));
            redirect('/workouts/create');
        }

        $workoutId = Workout::createWithSets(
            $userId,
            $data['workout_date'],
            $data['duration_minutes'],
            $data['notes'],
            $data['sets']
        );

        clear_old();
        set_flash('success', 'Workout logged successfully!');
        redirect('/workouts/view?id=' . $workoutId);
    }

    public function show(): void
    {
        require_role('member');

        $workoutId = (int) ($_GET['id'] ?? 0);
        $workout = Workout::findByIdAndUser($workoutId, current_user_id());

        if (!$workout) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Workout Not Found'], 'app');
            return;
        }

        $sets = WorkoutSet::getByWorkoutId($workoutId);

        View::render('member/workouts/show', [
            'pageTitle' => 'Workout Details',
            'workout' => $workout,
            'sets' => $sets,
        ], 'app');
    }

    public function edit(): void
    {
        require_role('member');

        $workoutId = (int) ($_GET['id'] ?? 0);
        $workout = Workout::findByIdAndUser($workoutId, current_user_id());

        if (!$workout) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Workout Not Found'], 'app');
            return;
        }

        $workoutSets = WorkoutSet::getByWorkoutId($workoutId);
        if (empty($workoutSets)) {
            $workoutSets = [['exercise_id' => '', 'sets' => 3, 'reps' => 10, 'weight_kg' => '0.00']];
        }

        $exercises = Exercise::getAll();

        View::render('member/workouts/form', [
            'pageTitle' => 'Edit Workout',
            'mode' => 'edit',
            'workout' => $workout,
            'workoutSets' => $workoutSets,
            'exercises' => $exercises,
        ], 'app');
        clear_old();
    }

    public function update(): void
    {
        require_role('member');
        Csrf::verifyOrAbort();

        $userId = current_user_id();
        $workoutId = (int) ($_POST['workout_id'] ?? 0);
        $existing = Workout::findByIdAndUser($workoutId, $userId);

        if (!$existing) {
            set_flash('error', 'Workout not found or access denied.');
            redirect('/workouts');
        }

        [$valid, $data, $errors] = $this->validateWorkoutInput($_POST);

        if (!$valid) {
            set_old([
                'workout_date' => $data['workout_date'],
                'duration_minutes' => (string) $data['duration_minutes'],
                'notes' => $data['notes'],
            ]);
            set_flash('error', implode(' ', $errors));
            redirect('/workouts/edit?id=' . $workoutId);
        }

        $updated = Workout::updateWithSets(
            $workoutId,
            $userId,
            $data['workout_date'],
            $data['duration_minutes'],
            $data['notes'],
            $data['sets']
        );

        clear_old();

        if (!$updated) {
            set_flash('error', 'Unable to update workout.');
            redirect('/workouts');
        }

        set_flash('success', 'Workout updated successfully.');
        redirect('/workouts/view?id=' . $workoutId);
    }

    public function delete(): void
    {
        require_role('member');
        Csrf::verifyOrAbort();

        $workoutId = (int) ($_POST['workout_id'] ?? 0);
        $deleted = Workout::deleteByIdAndUser($workoutId, current_user_id());

        if (!$deleted) {
            set_flash('error', 'Workout not found or you do not have permission to delete it.');
        } else {
            set_flash('success', 'Workout deleted successfully.');
        }

        redirect('/workouts');
    }

    private function validateWorkoutInput(array $input): array
    {
        $workoutDate = trim((string) ($input['workout_date'] ?? ''));
        $durationMinutes = (int) ($input['duration_minutes'] ?? 0);
        $notes = trim((string) ($input['notes'] ?? ''));

        $exerciseIds = $input['exercise_id'] ?? [];
        $setsArr = $input['sets'] ?? [];
        $repsArr = $input['reps'] ?? [];
        $weightsArr = $input['weight_kg'] ?? [];

        $errors = [];

        if (!$this->isValidDate($workoutDate)) {
            $errors[] = 'Please select a valid workout date.';
        }

        if ($durationMinutes < 1 || $durationMinutes > 600) {
            $errors[] = 'Duration must be between 1 and 600 minutes.';
        }

        if (strlen($notes) > 2000) {
            $errors[] = 'Notes cannot exceed 2000 characters.';
        }

        $parsedSets = [];
        if (is_array($exerciseIds)) {
            $count = count($exerciseIds);
            for ($i = 0; $i < $count; $i++) {
                $exId = (int) ($exerciseIds[$i] ?? 0);
                $sets = (int) ($setsArr[$i] ?? 0);
                $reps = (int) ($repsArr[$i] ?? 0);
                $weightRaw = str_replace(',', '.', trim((string) ($weightsArr[$i] ?? '0')));
                $weight = is_numeric($weightRaw) ? (float) $weightRaw : -1;

                if ($exId <= 0) {
                    $errors[] = 'Each exercise row must have an exercise selected.';
                    break;
                }
                if (!Exercise::findById($exId)) {
                    $errors[] = 'One of the selected exercises does not exist.';
                    break;
                }
                if ($sets < 1 || $sets > 100) {
                    $errors[] = 'Sets must be between 1 and 100.';
                    break;
                }
                if ($reps < 1 || $reps > 500) {
                    $errors[] = 'Reps must be between 1 and 500.';
                    break;
                }
                if ($weight < 0 || $weight > 1000) {
                    $errors[] = 'Weight must be between 0 and 1000 kg.';
                    break;
                }

                $parsedSets[] = [
                    'exercise_id' => $exId,
                    'sets' => $sets,
                    'reps' => $reps,
                    'weight_kg' => round($weight, 2),
                ];
            }
        }

        if (empty($parsedSets) && empty($errors)) {
            $errors[] = 'Please add at least one exercise to your workout.';
        }

        return [
            empty($errors),
            [
                'workout_date' => $workoutDate,
                'duration_minutes' => $durationMinutes,
                'notes' => $notes,
                'sets' => $parsedSets,
            ],
            $errors,
        ];
    }

    private function isValidDate(string $date): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }
        $dt = DateTime::createFromFormat('Y-m-d', $date);
        return $dt !== false && $dt->format('Y-m-d') === $date;
    }
}
