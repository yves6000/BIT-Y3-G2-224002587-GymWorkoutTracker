<?php
declare(strict_types=1);

/**
 * User Model
 */
final class User
{
    public static function findById(int $userId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT user_id, username, email, role, created_at FROM users WHERE user_id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findAuthById(int $userId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT user_id, username, email, password_hash, role, created_at FROM users WHERE user_id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByLogin(string $identifier): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT user_id, username, email, password_hash, role, created_at
             FROM users
             WHERE email = :email OR username = :username
             LIMIT 1'
        );
        $stmt->execute([
            ':email' => $identifier,
            ':username' => $identifier,
        ]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function existsUsername(string $username, ?int $excludeUserId = null): bool
    {
        $pdo = Database::getConnection();
        if ($excludeUserId !== null) {
            $stmt = $pdo->prepare('SELECT 1 FROM users WHERE username = :username AND user_id <> :exclude LIMIT 1');
            $stmt->execute([':username' => $username, ':exclude' => $excludeUserId]);
        } else {
            $stmt = $pdo->prepare('SELECT 1 FROM users WHERE username = :username LIMIT 1');
            $stmt->execute([':username' => $username]);
        }
        return (bool) $stmt->fetchColumn();
    }

    public static function existsEmail(string $email, ?int $excludeUserId = null): bool
    {
        $pdo = Database::getConnection();
        if ($excludeUserId !== null) {
            $stmt = $pdo->prepare('SELECT 1 FROM users WHERE email = :email AND user_id <> :exclude LIMIT 1');
            $stmt->execute([':email' => $email, ':exclude' => $excludeUserId]);
        } else {
            $stmt = $pdo->prepare('SELECT 1 FROM users WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
        }
        return (bool) $stmt->fetchColumn();
    }

    public static function create(string $username, string $email, string $passwordHash, string $role = 'member'): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password_hash, :role)'
        );
        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password_hash' => $passwordHash,
            ':role' => $role,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function updateProfile(int $userId, string $username, string $email): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE users SET username = :username, email = :email WHERE user_id = :id'
        );
        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':id' => $userId,
        ]);
    }

    public static function updatePassword(int $userId, string $passwordHash): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE user_id = :id');
        $stmt->execute([
            ':hash' => $passwordHash,
            ':id' => $userId,
        ]);
    }

    public static function updateRole(int $userId, string $role): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE users SET role = :role WHERE user_id = :id');
        $stmt->execute([
            ':role' => $role,
            ':id' => $userId,
        ]);
    }

    public static function deleteById(int $userId): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM users WHERE user_id = :id');
        $stmt->execute([':id' => $userId]);
        return $stmt->rowCount() > 0;
    }

    public static function getAllUsers(?string $search = null, ?string $roleFilter = null): array
    {
        $pdo = Database::getConnection();
        $sql = 'SELECT u.user_id, u.username, u.email, u.role, u.created_at,
                       COUNT(w.workout_id) AS workout_count,
                       COALESCE(SUM(w.duration_minutes), 0) AS total_minutes,
                       MAX(w.workout_date) AS last_workout_date
                FROM users u
                LEFT JOIN workouts w ON w.user_id = u.user_id';

        $conditions = [];
        $params = [];

        if ($search !== null && trim($search) !== '') {
            $conditions[] = '(u.username LIKE :search_u OR u.email LIKE :search_e)';
            $term = '%' . trim($search) . '%';
            $params[':search_u'] = $term;
            $params[':search_e'] = $term;
        }

        if ($roleFilter !== null && in_array($roleFilter, ['member', 'admin'], true)) {
            $conditions[] = 'u.role = :role';
            $params[':role'] = $roleFilter;
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' GROUP BY u.user_id, u.username, u.email, u.role, u.created_at
                  ORDER BY u.created_at DESC, u.user_id DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function countByRole(string $role = 'member'): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE role = :role');
        $stmt->execute([':role' => $role]);
        return (int) $stmt->fetchColumn();
    }

    public static function getRecentUsers(int $limit = 5, ?string $role = 'member'): array
    {
        $pdo = Database::getConnection();
        if ($role !== null) {
            $stmt = $pdo->prepare(
                'SELECT user_id, username, email, role, created_at
                 FROM users
                 WHERE role = :role
                 ORDER BY created_at DESC, user_id DESC
                 LIMIT :lim'
            );
            $stmt->bindValue(':role', $role, PDO::PARAM_STR);
        } else {
            $stmt = $pdo->prepare(
                'SELECT user_id, username, email, role, created_at
                 FROM users
                 ORDER BY created_at DESC, user_id DESC
                 LIMIT :lim'
            );
        }
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
