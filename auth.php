<?php
/**
 * EduBengal - Database-Free Session Authentication
 * Fixed credentials for science fair demonstration
 */

declare(strict_types=1);

define('ADMIN_EMAIL', 'admin@edu.com');
define('ADMIN_PASSWORD', 'adminpassword123');
define('SESSION_KEY', 'edu_logged_in');
define('SESSION_EMAIL_KEY', 'edu_admin_email');

/**
 * Start session safely (once per request).
 */
function startAuthSession(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start([
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
        ]);
    }
}

/**
 * Check whether the user is logged in.
 */
function isLoggedIn(): bool
{
    startAuthSession();
    return !empty($_SESSION[SESSION_KEY]) && $_SESSION[SESSION_KEY] === true;
}

/**
 * Validate login credentials against hardcoded admin values.
 */
function validateCredentials(string $email, string $password): bool
{
    $email = trim(strtolower($email));
    $expectedEmail = strtolower(ADMIN_EMAIL);

    if (!hash_equals($expectedEmail, $email)) {
        return false;
    }

    return hash_equals(ADMIN_PASSWORD, $password);
}

/**
 * Create authenticated session after successful login.
 */
function loginUser(string $email): void
{
    startAuthSession();
    session_regenerate_id(true);
    $_SESSION[SESSION_KEY] = true;
    $_SESSION[SESSION_EMAIL_KEY] = trim(strtolower($email));
}

/**
 * Destroy session on logout.
 */
function logoutUser(): void
{
    startAuthSession();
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
}

/**
 * Redirect unauthenticated users to login.php.
 */
function requireLogin(): void
{
    if (isLoggedIn()) {
        return;
    }

    $redirect = $_SERVER['REQUEST_URI'] ?? 'index.php';
    header('Location: login.php?redirect=' . urlencode($redirect));
    exit;
}

/**
 * Redirect already-logged-in users away from login page.
 */
function redirectIfLoggedIn(string $destination = 'index.php'): void
{
    if (isLoggedIn()) {
        header('Location: ' . $destination);
        exit;
    }
}

/**
 * Sanitize post-login redirect target (prevent open redirects).
 */
function sanitizeRedirect(string $target): string
{
    $target = trim($target);

    if ($target === '' || str_starts_with($target, 'http://') || str_starts_with($target, 'https://')) {
        return 'index.php';
    }

    if ($target[0] === '/') {
        return ltrim($target, '/');
    }

    return $target;
}
