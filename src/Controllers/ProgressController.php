<?php
declare(strict_types=1);

/**
 * Member Progress & Analytics Controller
 */
final class ProgressController
{
    public function index(): void
    {
        require_role('member');

        $userId = current_user_id();
        $summary = Workout::getSummaryStatsByUser($userId);
        $totalExerciseEntries = WorkoutSet::countByUser($userId);
        $periodCounts = Workout::getWeeklyAndMonthlyCount($userId);
        $topExercises = WorkoutSet::getTopExercisesByUser($userId, 8);
        $monthlyStats = Workout::getMonthlyStatsByUser($userId, 12);
        $workoutHistory = Workout::getByUser($userId);

        // Compute real workout frequency (average sessions per active week)
        $frequencyPerWeek = 0.0;
        if ($summary['total_workouts'] > 0 && !empty($summary['first_workout_date'])) {
            $firstTs = strtotime($summary['first_workout_date']);
            $lastTs = max(time(), strtotime((string) $summary['last_workout_date']));
            $days = max(1, (int) ceil(($lastTs - $firstTs) / 86400) + 1);
            $weeks = max(1.0, $days / 7.0);
            $frequencyPerWeek = round($summary['total_workouts'] / $weeks, 1);
        }

        $goals = $_SESSION['goals'][$userId] ?? [
            'weekly_target' => 4,
            'monthly_target' => 16,
        ];

        View::render('member/progress/index', [
            'pageTitle' => 'Progress & Analytics',
            'summary' => $summary,
            'totalExerciseEntries' => $totalExerciseEntries,
            'periodCounts' => $periodCounts,
            'frequencyPerWeek' => $frequencyPerWeek,
            'topExercises' => $topExercises,
            'monthlyStats' => $monthlyStats,
            'workoutHistory' => $workoutHistory,
            'goals' => $goals,
        ], 'app');
    }
}
