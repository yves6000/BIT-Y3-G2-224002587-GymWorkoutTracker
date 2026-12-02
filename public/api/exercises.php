<?php
/**
 * JSON API Endpoint: Exercises
 *
 * GET /api/exercises.php                -> Returns all exercises (supports ?q= and ?muscle_group=)
 * GET /api/exercises.php?id=5           -> Returns a single exercise object
 */

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/config/config.php';
require_once SRC_PATH . '/Core/Database.php';
require_once SRC_PATH . '/Core/Helpers.php';
require_once SRC_PATH . '/Models/Exercise.php';

start_secure_session();

if (!is_logged_in()) {
    json_response([
        'success' => false,
        'error' => 'Authentication required.',
    ], 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response([
        'success' => false,
        'error' => 'Method not allowed.',
    ], 405);
}

try {
    if (isset($_GET['id']) && $_GET['id'] !== '') {
        $exerciseId = (int) $_GET['id'];
        $exercise = Exercise::findById($exerciseId);

        if (!$exercise) {
            json_response([
                'success' => false,
                'error' => 'Exercise not found.',
            ], 404);
        }

        json_response([
            'success' => true,
            'data' => $exercise,
        ]);
    }

    $search = isset($_GET['q']) ? trim((string) $_GET['q']) : null;
    $muscleGroup = isset($_GET['muscle_group']) ? trim((string) $_GET['muscle_group']) : null;

    $exercises = Exercise::getAll($search, $muscleGroup);

    json_response([
        'success' => true,
        'count' => count($exercises),
        'data' => $exercises,
    ]);
} catch (Throwable $e) {
    json_response([
        'success' => false,
        'error' => 'Unable to load exercise data.',
    ], 500);
}
