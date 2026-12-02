<?php
declare(strict_types=1);

/**
 * WorkoutSet Model
 */
final class WorkoutSet
{
    public static function getByWorkoutId(int $workoutId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT ws.set_id, ws.workout_id, ws.exercise_id, ws.reps, ws.weight_kg, ws.sets,
                    e.name AS exercise_name, e.muscle_group, e.description AS exercise_description
             FROM workout_sets ws
             INNER JOIN exercises e ON e.exercise_id = ws.exercise_id
             WHERE ws.workout_id = :workout_id
             ORDER BY ws.set_id ASC'
        );
        $stmt->execute([':workout_id' => $workoutId]);
        return $stmt->fetchAll();
    }

    public static function insertBatch(int $workoutId, array $sets, ?PDO $pdo = null): void
    {
        $conn = $pdo ?? Database::getConnection();
        $stmt = $conn->prepare(
            'INSERT INTO workout_sets (workout_id, exercise_id, reps, weight_kg, sets)
             VALUES (:workout_id, :exercise_id, :reps, :weight_kg, :sets)'
        );

        foreach ($sets as $item) {
            $stmt->execute([
                ':workout_id' => $workoutId,
                ':exercise_id' => (int) $item['exercise_id'],
                ':reps' => (int) $item['reps'],
                ':weight_kg' => (float) $item['weight_kg'],
                ':sets' => (int) $item['sets'],
            ]);
        }
    }

    public static function deleteByWorkoutId(int $workoutId, ?PDO $pdo = null): void
    {
        $conn = $pdo ?? Database::getConnection();
        $stmt = $conn->prepare('DELETE FROM workout_sets WHERE workout_id = :workout_id');
        $stmt->execute([':workout_id' => $workoutId]);
    }

    public static function countByUser(int $userId): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT COUNT(ws.set_id)
             FROM workout_sets ws
             INNER JOIN workouts w ON w.workout_id = ws.workout_id
             WHERE w.user_id = :user_id'
        );
        $stmt->execute([':user_id' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    public static function getTopExercisesByUser(int $userId, int $limit = 6): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT e.exercise_id, e.name, e.muscle_group,
                    COUNT(ws.set_id) AS times_logged,
                    COALESCE(SUM(ws.sets), 0) AS total_sets,
                    COALESCE(SUM(ws.sets * ws.reps), 0) AS total_reps,
                    COALESCE(MAX(ws.weight_kg), 0) AS max_weight_kg,
                    COALESCE(SUM(ws.sets * ws.reps * ws.weight_kg), 0) AS total_volume
             FROM workout_sets ws
             INNER JOIN workouts w ON w.workout_id = ws.workout_id
             INNER JOIN exercises e ON e.exercise_id = ws.exercise_id
             WHERE w.user_id = :user_id
             GROUP BY e.exercise_id, e.name, e.muscle_group
             ORDER BY times_logged DESC, total_sets DESC, e.name ASC
             LIMIT :lim'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
