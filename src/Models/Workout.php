<?php
declare(strict_types=1);

/**
 * Workout Model
 */
final class Workout
{
    public static function getByUser(
        int $userId,
        ?string $search = null,
        ?string $dateFrom = null,
        ?string $dateTo = null
    ): array {
        $pdo = Database::getConnection();
        $sql = 'SELECT w.workout_id, w.user_id, w.workout_date, w.notes, w.duration_minutes,
                       COUNT(ws.set_id) AS exercise_count,
                       COALESCE(SUM(ws.sets), 0) AS total_sets,
                       COALESCE(SUM(ws.sets * ws.reps * ws.weight_kg), 0) AS total_volume,
                       GROUP_CONCAT(DISTINCT e.name ORDER BY ws.set_id SEPARATOR ", ") AS exercise_names
                FROM workouts w
                LEFT JOIN workout_sets ws ON ws.workout_id = w.workout_id
                LEFT JOIN exercises e ON e.exercise_id = ws.exercise_id
                WHERE w.user_id = :user_id';

        $params = [':user_id' => $userId];

        if ($dateFrom !== null && $dateFrom !== '') {
            $sql .= ' AND w.workout_date >= :date_from';
            $params[':date_from'] = $dateFrom;
        }

        if ($dateTo !== null && $dateTo !== '') {
            $sql .= ' AND w.workout_date <= :date_to';
            $params[':date_to'] = $dateTo;
        }

        if ($search !== null && trim($search) !== '') {
            $term = '%' . trim($search) . '%';
            $sql .= ' AND (w.notes LIKE :search_notes OR EXISTS (
                          SELECT 1
                          FROM workout_sets ws2
                          INNER JOIN exercises e2 ON e2.exercise_id = ws2.exercise_id
                          WHERE ws2.workout_id = w.workout_id
                            AND (e2.name LIKE :search_ex OR e2.muscle_group LIKE :search_mg)
                      ))';
            $params[':search_notes'] = $term;
            $params[':search_ex'] = $term;
            $params[':search_mg'] = $term;
        }

        $sql .= ' GROUP BY w.workout_id, w.user_id, w.workout_date, w.notes, w.duration_minutes
                  ORDER BY w.workout_date DESC, w.workout_id DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function findByIdAndUser(int $workoutId, int $userId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT workout_id, user_id, workout_date, notes, duration_minutes
             FROM workouts
             WHERE workout_id = :id AND user_id = :user_id
             LIMIT 1'
        );
        $stmt->execute([
            ':id' => $workoutId,
            ':user_id' => $userId,
        ]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function createWithSets(
        int $userId,
        string $workoutDate,
        int $durationMinutes,
        ?string $notes,
        array $sets
    ): int {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO workouts (user_id, workout_date, notes, duration_minutes)
                 VALUES (:user_id, :workout_date, :notes, :duration_minutes)'
            );
            $stmt->execute([
                ':user_id' => $userId,
                ':workout_date' => $workoutDate,
                ':notes' => $notes !== '' ? $notes : null,
                ':duration_minutes' => $durationMinutes,
            ]);

            $workoutId = (int) $pdo->lastInsertId();
            WorkoutSet::insertBatch($workoutId, $sets, $pdo);

            $pdo->commit();
            return $workoutId;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function updateWithSets(
        int $workoutId,
        int $userId,
        string $workoutDate,
        int $durationMinutes,
        ?string $notes,
        array $sets
    ): bool {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $ownerStmt = $pdo->prepare(
                'SELECT workout_id FROM workouts WHERE workout_id = :id AND user_id = :user_id LIMIT 1'
            );
            $ownerStmt->execute([':id' => $workoutId, ':user_id' => $userId]);
            if (!$ownerStmt->fetchColumn()) {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare(
                'UPDATE workouts
                 SET workout_date = :workout_date,
                     notes = :notes,
                     duration_minutes = :duration_minutes
                 WHERE workout_id = :id AND user_id = :user_id'
            );
            $stmt->execute([
                ':workout_date' => $workoutDate,
                ':notes' => $notes !== '' ? $notes : null,
                ':duration_minutes' => $durationMinutes,
                ':id' => $workoutId,
                ':user_id' => $userId,
            ]);

            WorkoutSet::deleteByWorkoutId($workoutId, $pdo);
            WorkoutSet::insertBatch($workoutId, $sets, $pdo);

            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function deleteByIdAndUser(int $workoutId, int $userId): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM workouts WHERE workout_id = :id AND user_id = :user_id');
        $stmt->execute([':id' => $workoutId, ':user_id' => $userId]);
        return $stmt->rowCount() > 0;
    }

    public static function getSummaryStatsByUser(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) AS total_workouts,
                    COALESCE(SUM(duration_minutes), 0) AS total_minutes,
                    COALESCE(AVG(duration_minutes), 0) AS avg_minutes,
                    MIN(workout_date) AS first_workout_date,
                    MAX(workout_date) AS last_workout_date
             FROM workouts
             WHERE user_id = :user_id'
        );
        $stmt->execute([':user_id' => $userId]);
        $row = $stmt->fetch();

        return [
            'total_workouts' => (int) ($row['total_workouts'] ?? 0),
            'total_minutes' => (int) ($row['total_minutes'] ?? 0),
            'avg_minutes' => (int) round((float) ($row['avg_minutes'] ?? 0)),
            'first_workout_date' => $row['first_workout_date'] ?? null,
            'last_workout_date' => $row['last_workout_date'] ?? null,
        ];
    }

    public static function getWeeklyAndMonthlyCount(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT
                SUM(CASE WHEN YEARWEEK(workout_date, 1) = YEARWEEK(CURDATE(), 1) THEN 1 ELSE 0 END) AS weekly_workouts,
                SUM(CASE WHEN DATE_FORMAT(workout_date, "%Y-%m") = DATE_FORMAT(CURDATE(), "%Y-%m") THEN 1 ELSE 0 END) AS monthly_workouts
             FROM workouts
             WHERE user_id = :user_id'
        );
        $stmt->execute([':user_id' => $userId]);
        $row = $stmt->fetch();

        return [
            'weekly_workouts' => (int) ($row['weekly_workouts'] ?? 0),
            'monthly_workouts' => (int) ($row['monthly_workouts'] ?? 0),
        ];
    }

    public static function getMonthlyStatsByUser(int $userId, int $limitMonths = 6): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT DATE_FORMAT(w.workout_date, "%Y-%m") AS month_key,
                    DATE_FORMAT(w.workout_date, "%b %Y") AS month_label,
                    COUNT(w.workout_id) AS workout_count,
                    COALESCE(SUM(w.duration_minutes), 0) AS total_minutes,
                    COALESCE(SUM(ws_agg.exercise_entries), 0) AS exercise_entries,
                    COALESCE(SUM(ws_agg.total_volume), 0) AS total_volume
             FROM workouts w
             LEFT JOIN (
                 SELECT workout_id,
                        COUNT(set_id) AS exercise_entries,
                        COALESCE(SUM(sets * reps * weight_kg), 0) AS total_volume
                 FROM workout_sets
                 GROUP BY workout_id
             ) ws_agg ON ws_agg.workout_id = w.workout_id
             WHERE w.user_id = :user_id
             GROUP BY month_key, month_label
             ORDER BY month_key DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limitMonths, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getRecentByUser(int $userId, int $limit = 5): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT w.workout_id, w.workout_date, w.notes, w.duration_minutes,
                    COUNT(ws.set_id) AS exercise_count,
                    GROUP_CONCAT(DISTINCT e.name ORDER BY ws.set_id SEPARATOR ", ") AS exercise_names
             FROM workouts w
             LEFT JOIN workout_sets ws ON ws.workout_id = w.workout_id
             LEFT JOIN exercises e ON e.exercise_id = ws.exercise_id
             WHERE w.user_id = :user_id
             GROUP BY w.workout_id, w.workout_date, w.notes, w.duration_minutes
             ORDER BY w.workout_date DESC, w.workout_id DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function countAll(): int
    {
        $pdo = Database::getConnection();
        return (int) $pdo->query('SELECT COUNT(*) FROM workouts')->fetchColumn();
    }

    public static function getRecentGlobal(int $limit = 8): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT w.workout_id, w.workout_date, w.duration_minutes, w.notes,
                    u.user_id, u.username,
                    COUNT(ws.set_id) AS exercise_count
             FROM workouts w
             INNER JOIN users u ON u.user_id = w.user_id
             LEFT JOIN workout_sets ws ON ws.workout_id = w.workout_id
             GROUP BY w.workout_id, w.workout_date, w.duration_minutes, w.notes, u.user_id, u.username
             ORDER BY w.workout_date DESC, w.workout_id DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getByMemberForAdmin(int $userId, int $limit = 20): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT w.workout_id, w.workout_date, w.duration_minutes, w.notes,
                    COUNT(ws.set_id) AS exercise_count,
                    GROUP_CONCAT(DISTINCT e.name ORDER BY ws.set_id SEPARATOR ", ") AS exercise_names
             FROM workouts w
             LEFT JOIN workout_sets ws ON ws.workout_id = w.workout_id
             LEFT JOIN exercises e ON e.exercise_id = ws.exercise_id
             WHERE w.user_id = :user_id
             GROUP BY w.workout_id, w.workout_date, w.duration_minutes, w.notes
             ORDER BY w.workout_date DESC, w.workout_id DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
