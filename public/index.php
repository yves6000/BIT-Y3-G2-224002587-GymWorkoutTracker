<?php
/**
 * Gym Workout Tracker — Application Front Controller
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/src/config/config.php';
require_once SRC_PATH . '/Core/Database.php';
require_once SRC_PATH . '/Core/Helpers.php';
require_once SRC_PATH . '/Core/Csrf.php';
require_once SRC_PATH . '/Core/View.php';
require_once SRC_PATH . '/Core/Router.php';

// Autoload Models and Controllers
spl_autoload_register(static function (string $class): void {
    $directories = [
        SRC_PATH . '/Models/',
        SRC_PATH . '/Controllers/',
    ];

    foreach ($directories as $dir) {
        $file = $dir . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

start_secure_session();

$router = new Router();

// Root & Authentication Routes
$router->get('/', static function (): void {
    if (is_logged_in()) {
        redirect(is_admin() ? '/admin' : '/dashboard');
    }
    View::render('landing', [
        'pageTitle' => 'Gym Tracker',
        'isLandingPage' => true,
    ], 'app');
});

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/logout', [AuthController::class, 'logout']);

// Member Routes
$router->get('/dashboard', [DashboardController::class, 'index']);
$router->post('/goals', [DashboardController::class, 'updateGoals']);

$router->get('/workouts', [WorkoutController::class, 'index']);
$router->get('/workouts/create', [WorkoutController::class, 'create']);
$router->post('/workouts/store', [WorkoutController::class, 'store']);
$router->get('/workouts/view', [WorkoutController::class, 'show']);
$router->get('/workouts/edit', [WorkoutController::class, 'edit']);
$router->post('/workouts/update', [WorkoutController::class, 'update']);
$router->post('/workouts/delete', [WorkoutController::class, 'delete']);

$router->get('/exercises', [ExerciseController::class, 'index']);
$router->get('/progress', [ProgressController::class, 'index']);

$router->get('/profile', [ProfileController::class, 'show']);
$router->post('/profile/update', [ProfileController::class, 'updateProfile']);
$router->post('/profile/password', [ProfileController::class, 'updatePassword']);

// Administrator Routes
$router->get('/admin', [AdminController::class, 'dashboard']);
$router->get('/admin/exercises', [AdminController::class, 'exercises']);
$router->get('/admin/exercises/create', [AdminController::class, 'createExercise']);
$router->post('/admin/exercises/store', [AdminController::class, 'storeExercise']);
$router->get('/admin/exercises/edit', [AdminController::class, 'editExercise']);
$router->post('/admin/exercises/update', [AdminController::class, 'updateExercise']);
$router->post('/admin/exercises/delete', [AdminController::class, 'deleteExercise']);

$router->get('/admin/members', [AdminController::class, 'members']);
$router->get('/admin/members/create', [AdminController::class, 'createMember']);
$router->post('/admin/members/store', [AdminController::class, 'storeMember']);
$router->get('/admin/members/view', [AdminController::class, 'viewMember']);
$router->post('/admin/members/role', [AdminController::class, 'updateRole']);
$router->post('/admin/members/delete', [AdminController::class, 'deleteMember']);
$router->get('/admin/profile', [ProfileController::class, 'show']);

try {
    $router->dispatch();
} catch (DatabaseConnectionException $exception) {
    http_response_code(503);
    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Service Unavailable</title>
        <style>
            body { margin: 0; padding: 2rem; font: 16px/1.5 Arial, sans-serif; color: #222; background: #f5f5f5; }
            main { max-width: 36rem; margin: 10vh auto; padding: 2rem; background: #fff; border-radius: 8px; }
            h1 { margin-top: 0; }
        </style>
    </head>
    <body>
        <main>
            <h1>Database connection fails</h1>
            <p>The application cannot connect to the database right now. Please try again later.</p>
        </main>
    </body>
    </html>
    <?php
}
