<?php
declare(strict_types=1);

/**
 * CSRF Token Protection
 */
final class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    public static function token(): string
    {
        if (empty($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION[self::SESSION_KEY];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(self::token()) . '">';
    }

    public static function verify(?string $submittedToken): bool
    {
        if (empty($_SESSION[self::SESSION_KEY]) || empty($submittedToken)) {
            return false;
        }
        return hash_equals((string) $_SESSION[self::SESSION_KEY], $submittedToken);
    }

    public static function verifyOrAbort(): void
    {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!self::verify(is_string($token) ? $token : null)) {
            http_response_code(403);
            set_flash('error', 'Security verification failed (invalid CSRF token). Please try again.');
            $referer = $_SERVER['HTTP_REFERER'] ?? '';
            if ($referer !== '') {
                header('Location: ' . $referer);
                exit;
            }
            redirect('/');
        }
    }
}
