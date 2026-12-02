<?php
declare(strict_types=1);

/**
 * Member Exercises Library Controller
 */
final class ExerciseController
{
    public function index(): void
    {
        require_role('member');

        $search = trim((string) ($_GET['q'] ?? ''));
        $muscleGroup = trim((string) ($_GET['muscle_group'] ?? ''));

        $exercises = Exercise::getAll($search, $muscleGroup);
        $muscleGroups = Exercise::getMuscleGroups();

        View::render('member/exercises/index', [
            'pageTitle' => 'Exercise Library',
            'exercises' => $exercises,
            'muscleGroups' => $muscleGroups,
            'search' => $search,
            'selectedGroup' => $muscleGroup,
        ], 'app');
    }
}
