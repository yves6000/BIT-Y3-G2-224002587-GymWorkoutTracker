<?php
declare(strict_types=1);

/**
 * Global Helper Functions for escaping, URLs, auth state, flashes, and formatting.
 */

function e(?string $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_path(): string
{
    if (BASE_URL !== '') {
        return rtrim(str_replace('\\', '/', BASE_URL), '/');
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

    if (str_ends_with($dir, '/api')) {
        $dir = rtrim(str_replace('\\', '/', dirname($dir)), '/');
    }

    return ($dir === '.' || $dir === '/') ? '' : $dir;
}

function url(string $path = '/'): string
{
    $base = base_path();
    $cleanPath = '/' . ltrim($path, '/');
    if ($cleanPath === '//') {
        $cleanPath = '/';
    }
    return $base . $cleanPath;
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function current_route_path(): string
{
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    $uriPath = parse_url($requestUri, PHP_URL_PATH) ?: '/';
    $base = base_path();

    if ($base !== '' && str_starts_with($uriPath, $base)) {
        $uriPath = substr($uriPath, strlen($base));
    }

    $uriPath = '/' . ltrim((string) $uriPath, '/');
    if ($uriPath !== '/' && str_ends_with($uriPath, '/')) {
        $uriPath = rtrim($uriPath, '/');
    }

    if ($uriPath === '/index.php') {
        $uriPath = '/';
    }

    return $uriPath;
}

function is_active_nav(string $pattern, bool $exact = false): bool
{
    $current = current_route_path();
    if ($exact) {
        return $current === $pattern;
    }
    return $current === $pattern || str_starts_with($current, rtrim($pattern, '/') . '/');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['_flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['_flash'])) {
        return null;
    }
    $flash = $_SESSION['_flash'];
    unset($_SESSION['_flash']);
    return $flash;
}

function set_old(array $data): void
{
    $_SESSION['_old'] = $data;
}

function old(string $key, string $default = ''): string
{
    if (isset($_SESSION['_old'][$key]) && !is_array($_SESSION['_old'][$key])) {
        return (string) $_SESSION['_old'][$key];
    }
    return $default;
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $savePath = (string) session_save_path();
    if ($savePath === '' || !@is_dir($savePath) || !@is_writable($savePath)) {
        session_save_path(sys_get_temp_dir());
    }

    session_name(SESSION_NAME);
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) && !empty($_SESSION['user']['user_id']);
}

function current_user(): ?array
{
    return is_logged_in() ? $_SESSION['user'] : null;
}

function current_user_id(): int
{
    return (int) ($_SESSION['user']['user_id'] ?? 0);
}

function current_user_role(): string
{
    return (string) ($_SESSION['user']['role'] ?? '');
}

function is_admin(): bool
{
    return is_logged_in() && current_user_role() === 'admin';
}

function is_member(): bool
{
    return is_logged_in() && current_user_role() === 'member';
}

function require_auth(): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Please sign in to continue.');
        redirect('/login');
    }
}

function require_role(string $role): void
{
    require_auth();
    if (current_user_role() !== $role) {
        http_response_code(403);
        View::render('errors/403', [
            'pageTitle' => 'Access Denied',
        ], 'app');
        exit;
    }
}

function user_initials(string $username): string
{
    $clean = trim($username);
    if ($clean === '') {
        return 'GT';
    }
    $parts = preg_split('/[\s_-]+/', $clean);
    if (count($parts) >= 2 && $parts[0] !== '' && $parts[1] !== '') {
        return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
    }
    return strtoupper(substr($clean, 0, min(2, strlen($clean))));
}

function format_date(?string $date): string
{
    if (!$date) {
        return '—';
    }
    $ts = strtotime($date);
    return $ts ? date('M j, Y', $ts) : $date;
}

function format_datetime(?string $datetime): string
{
    if (!$datetime) {
        return '—';
    }
    $ts = strtotime($datetime);
    return $ts ? date('M j, Y · g:i A', $ts) : $datetime;
}

function format_duration(int $minutes): string
{
    if ($minutes < 60) {
        return $minutes . ' min';
    }
    $hours = intdiv($minutes, 60);
    $rem = $minutes % 60;
    return $rem > 0 ? "{$hours}h {$rem}m" : "{$hours}h";
}

function json_response(array $payload, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}
