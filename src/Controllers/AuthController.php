<?php
declare(strict_types=1);

/**
 * Authentication Controller
 */
final class AuthController
{
    public function showLogin(): void
    {
        if (is_logged_in()) {
            redirect(is_admin() ? '/admin' : '/dashboard');
        }

        View::render('auth/login', [
            'pageTitle' => 'Sign In',
        ], 'app');
        clear_old();
    }

    public function login(): void
    {
        if (is_logged_in()) {
            redirect(is_admin() ? '/admin' : '/dashboard');
        }

        Csrf::verifyOrAbort();

        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        set_old(['identifier' => $identifier]);

        if ($identifier === '' || $password === '') {
            set_flash('error', 'Please enter both your email/username and password.');
            redirect('/login');
        }

        $user = User::findByLogin($identifier);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            set_flash('error', 'Invalid credentials. Please check your email/username and password.');
            redirect('/login');
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'user_id' => (int) $user['user_id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role'],
            'created_at' => $user['created_at'],
        ];

        clear_old();
        set_flash('success', 'Welcome back, ' . $user['username'] . '!');
        redirect($user['role'] === 'admin' ? '/admin' : '/dashboard');
    }

    public function showRegister(): void
    {
        if (is_logged_in()) {
            redirect(is_admin() ? '/admin' : '/dashboard');
        }

        View::render('auth/register', [
            'pageTitle' => 'Create Account',
        ], 'app');
        clear_old();
    }

    public function register(): void
    {
        if (is_logged_in()) {
            redirect(is_admin() ? '/admin' : '/dashboard');
        }

        Csrf::verifyOrAbort();

        $username = trim((string) ($_POST['username'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        set_old([
            'username' => $username,
            'email' => $email,
        ]);

        $errors = [];

        if ($username === '' || !preg_match('/^[a-zA-Z0-9_.-]{3,30}$/', $username)) {
            $errors[] = 'Username must be 3–30 characters and contain only letters, numbers, dots, underscores, or hyphens.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
            $errors[] = 'Please provide a valid email address.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }

        if ($password !== $confirmPassword) {
            $errors[] = 'Password confirmation does not match.';
        }

        if (empty($errors)) {
            if (User::existsUsername($username)) {
                $errors[] = 'That username is already taken.';
            }
            if (User::existsEmail($email)) {
                $errors[] = 'An account with that email address already exists.';
            }
        }

        if (!empty($errors)) {
            set_flash('error', implode(' ', $errors));
            redirect('/register');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $userId = User::create($username, $email, $hash, 'member');
        $createdUser = User::findById($userId);

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'user_id' => (int) $createdUser['user_id'],
            'username' => $createdUser['username'],
            'email' => $createdUser['email'],
            'role' => $createdUser['role'],
            'created_at' => $createdUser['created_at'],
        ];

        clear_old();
        set_flash('success', 'Account created! Welcome to Gym Workout Tracker, ' . $createdUser['username'] . '.');
        redirect('/dashboard');
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verifyOrAbort();
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        session_destroy();
        start_secure_session();
        set_flash('success', 'You have been signed out securely.');
        redirect('/login');
    }
}
