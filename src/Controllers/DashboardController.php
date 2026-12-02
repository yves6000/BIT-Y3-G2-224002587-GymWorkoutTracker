<?php
declare(strict_types=1);

/**
 * Member Dashboard Controller
 */
final class DashboardController
{
    public function index(): void
    {
        require_role('member');

        $userId = current_user_id();
        $summary = Workout::getSummaryStatsByUser($userId);
        $totalExerciseEntries = WorkoutSet::countByUser($userId);
        $periodCounts = Workout::getWeeklyAndMonthlyCount($userId);
        $recentWorkouts = Workout::getRecentByUser($userId, 5);
        $topExercises = WorkoutSet::getTopExercisesByUser($userId, 4);
        $monthlyStats = Workout::getMonthlyStatsByUser($userId, 4);

        $goals = $_SESSION['goals'][$userId] ?? [
            'weekly_target' => 4,
            'monthly_target' => 16,
        ];

        View::render('member/dashboard', [
            'pageTitle' => 'Member Home',
            'summary' => $summary,
            'totalExerciseEntries' => $totalExerciseEntries,
            'periodCounts' => $periodCounts,
            'recentWorkouts' => $recentWorkouts,
            'topExercises' => $topExercises,
            'monthlyStats' => $monthlyStats,
            'goals' => $goals,
        ], 'app');
    }

    public function updateGoals(): void
    {
        require_role('member');
        Csrf::verifyOrAbort();

        $userId = current_user_id();
        $weekly = (int) ($_POST['weekly_target'] ?? 4);
        $monthly = (int) ($_POST['monthly_target'] ?? 16);

        if ($weekly < 1 || $weekly > 21 || $monthly < 1 || $monthly > 90) {
            set_flash('error', 'Weekly target must be 1–21 and monthly target must be 1–90 workouts.');
            redirect('/dashboard');
        }

        $_SESSION['goals'][$userId] = [
            'weekly_target' => $weekly,
            'monthly_target' => $monthly,
        ];

        $returnTo = ($_POST['return_to'] ?? '') === 'progress' ? '/progress' : '/dashboard';
        set_flash('success', 'Session workout targets updated. Progress reflects your actual logged workouts.');
        redirect($returnTo);
    }
}
