<?php
declare(strict_types=1);

/**
 * Exercise Model
 */
final class Exercise
{
    public static function getAll(?string $search = null, ?string $muscleGroup = null): array
    {
        $pdo = Database::getConnection();
        $sql = 'SELECT exercise_id, name, muscle_group, description FROM exercises';
        $conditions = [];
        $params = [];

        if ($search !== null && trim($search) !== '') {
            $conditions[] = '(name LIKE :search_n OR description LIKE :search_d OR muscle_group LIKE :search_m)';
            $term = '%' . trim($search) . '%';
            $params[':search_n'] = $term;
            $params[':search_d'] = $term;
            $params[':search_m'] = $term;
        }

        if ($muscleGroup !== null && trim($muscleGroup) !== '') {
            $conditions[] = 'muscle_group = :muscle_group';
            $params[':muscle_group'] = trim($muscleGroup);
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY muscle_group ASC, name ASC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getMuscleGroups(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT DISTINCT muscle_group FROM exercises ORDER BY muscle_group ASC');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function findById(int $exerciseId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT exercise_id, name, muscle_group, description FROM exercises WHERE exercise_id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $exerciseId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function existsByName(string $name, ?int $excludeId = null): bool
    {
        $pdo = Database::getConnection();
        if ($excludeId !== null) {
            $stmt = $pdo->prepare('SELECT 1 FROM exercises WHERE name = :name AND exercise_id <> :exclude LIMIT 1');
            $stmt->execute([':name' => $name, ':exclude' => $excludeId]);
        } else {
            $stmt = $pdo->prepare('SELECT 1 FROM exercises WHERE name = :name LIMIT 1');
            $stmt->execute([':name' => $name]);
        }
        return (bool) $stmt->fetchColumn();
    }

    public static function create(string $name, string $muscleGroup, string $description): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO exercises (name, muscle_group, description) VALUES (:name, :muscle_group, :description)'
        );
        $stmt->execute([
            ':name' => $name,
            ':muscle_group' => $muscleGroup,
            ':description' => $description,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $exerciseId, string $name, string $muscleGroup, string $description): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE exercises
             SET name = :name, muscle_group = :muscle_group, description = :description
             WHERE exercise_id = :id'
        );
        $stmt->execute([
            ':name' => $name,
            ':muscle_group' => $muscleGroup,
            ':description' => $description,
            ':id' => $exerciseId,
        ]);
    }

    public static function isUsedInWorkouts(int $exerciseId): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT 1 FROM workout_sets WHERE exercise_id = :id LIMIT 1');
        $stmt->execute([':id' => $exerciseId]);
        return (bool) $stmt->fetchColumn();
    }

    public static function delete(int $exerciseId): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM exercises WHERE exercise_id = :id');
        $stmt->execute([':id' => $exerciseId]);
    }

    public static function countAll(): int
    {
        $pdo = Database::getConnection();
        return (int) $pdo->query('SELECT COUNT(*) FROM exercises')->fetchColumn();
    }
}
