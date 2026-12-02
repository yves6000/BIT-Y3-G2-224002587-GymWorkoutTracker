<?php
declare(strict_types=1);

/**
 * Profile Controller (Shared securely for Member and Admin)
 */
final class ProfileController
{
    public function show(): void
    {
        require_auth();

        $user = User::findById(current_user_id());
        if (!$user) {
            redirect('/logout');
        }

        $viewName = $user['role'] === 'admin' ? 'admin/profile' : 'member/profile';

        View::render($viewName, [
            'pageTitle' => 'My Profile',
            'profileUser' => $user,
        ], 'app');
        clear_old();
    }

    public function updateProfile(): void
    {
        require_auth();
        Csrf::verifyOrAbort();

        $userId = current_user_id();
        $username = trim((string) ($_POST['username'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));

        set_old([
            'username' => $username,
            'email' => $email,
        ]);

        $errors = [];

        if ($username === '' || !preg_match('/^[a-zA-Z0-9_.-]{3,30}$/', $username)) {
            $errors[] = 'Username must be 3–30 characters (letters, numbers, dots, underscores, or hyphens).';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (empty($errors)) {
            if (User::existsUsername($username, $userId)) {
                $errors[] = 'That username is already used by another account.';
            }
            if (User::existsEmail($email, $userId)) {
                $errors[] = 'That email address is already registered to another account.';
            }
        }

        if (!empty($errors)) {
            set_flash('error', implode(' ', $errors));
            redirect(is_admin() ? '/admin/profile' : '/profile');
        }

        User::updateProfile($userId, $username, $email);
        $_SESSION['user']['username'] = $username;
        $_SESSION['user']['email'] = $email;

        clear_old();
        set_flash('success', 'Profile details updated successfully.');
        redirect(is_admin() ? '/admin/profile' : '/profile');
    }

    public function updatePassword(): void
    {
        require_auth();
        Csrf::verifyOrAbort();

        $userId = current_user_id();
        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        $authUser = User::findAuthById($userId);
        if (!$authUser) {
            redirect('/logout');
        }

        $errors = [];

        if (!password_verify($currentPassword, $authUser['password_hash'])) {
            $errors[] = 'Current password is incorrect.';
        }

        if (strlen($newPassword) < 8) {
            $errors[] = 'New password must be at least 8 characters long.';
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = 'New password and confirmation do not match.';
        }

        if (!empty($errors)) {
            set_flash('error', implode(' ', $errors));
            redirect(is_admin() ? '/admin/profile' : '/profile');
        }

        User::updatePassword($userId, password_hash($newPassword, PASSWORD_DEFAULT));
        session_regenerate_id(true);

        set_flash('success', 'Password changed successfully.');
        redirect(is_admin() ? '/admin/profile' : '/profile');
    }
}
