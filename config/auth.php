<?php
/**
 * FEMORA - Authentication & Role Helpers (config/auth.php)
 */
require_once __DIR__ . '/../includes/helpers.php';

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function current_user_id(): int
{
    return (int) ($_SESSION['user_id'] ?? 0);
}

function current_user_role(): string
{
    return (string) ($_SESSION['user_role'] ?? '');
}

function current_user_name(): string
{
    return (string) ($_SESSION['user_name'] ?? '');
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id']    = (int) $user['id'];
    $_SESSION['user_name']  = $user['full_name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role']  = $user['role'];
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}

function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('warning', 'Please log in to continue.');
        header('Location: ' . base_url('pages/login.php'));
        exit;
    }
}

function require_role(array $allowedRoles): void
{
    require_login();
    if (!in_array(current_user_role(), $allowedRoles, true)) {
        set_flash('danger', 'You do not have permission to access that page.');
        header('Location: ' . base_url('index.php'));
        exit;
    }
}

/**
 * Restrict Growth Tools & Collaboration Corner strictly to logged-in entrepreneurs.
 * Redirects visitors, customers, and other roles straight to Home with a friendly message.
 */
function require_entrepreneur_only(): void
{
    if (!is_logged_in() || current_user_role() !== 'entrepreneur') {
        set_flash('warning', 'That tool is only for logged-in entrepreneurs. Please log in with an entrepreneur account to use it.');
        header('Location: ' . base_url('index.php'));
        exit;
    }
}

/**
 * Generate or return a session CSRF token to protect POST forms.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
