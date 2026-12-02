<?php
/**
 * Application & Database Configuration
 *
 * Update DB_HOST, DB_NAME, DB_USER, and DB_PASS to match your XAMPP MySQL settings.
 * Leave BASE_URL empty ('') to auto-detect, or set explicitly (e.g. '/gym_workout_tracker/public').
 */

declare(strict_types=1);

define('APP_NAME', 'Cgym');
define('APP_ROOT', dirname(__DIR__, 2));
define('SRC_PATH', APP_ROOT . DIRECTORY_SEPARATOR . 'src');
define('PUBLIC_PATH', APP_ROOT . DIRECTORY_SEPARATOR . 'public');

// Database settings (default XAMPP credentials)
define('DB_HOST', getenv('GYM_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('GYM_DB_PORT') ?: '3306');
define('DB_NAME', getenv('GYM_DB_NAME') ?: 'gym_workout_tracker');
define('DB_USER', getenv('GYM_DB_USER') ?: 'root');
define('DB_PASS', getenv('GYM_DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// Base URL path (e.g. '/gym_workout_tracker/public' or '' for auto-detection)
define('BASE_URL', getenv('GYM_BASE_URL') !== false ? (string) getenv('GYM_BASE_URL') : '');

// Session cookie configuration
define('SESSION_NAME', 'GYM_TRACKER_SESSID');
