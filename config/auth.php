<?php
// config/auth.php
// Session-based authentication helpers.
// Wraps Auth static methods for backward compatibility.

session_start();

/**
 * Auth — static authentication class.
 * OOP Concepts: Class, Static methods, Encapsulation
 */
class Auth
{
    /**
     * Check if a user is logged in (session active).
     */
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Check if the logged-in user has a specific role.
     */
    public static function hasRole(string $roleName): bool
    {
        if (!self::isLoggedIn()) {
            return false;
        }
        return in_array($roleName, $_SESSION['roles'] ?? []);
    }

    /**
     * Redirect to login if not authenticated.
     */
    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            header('Location: ' . url('login.php'));
            exit();
        }
    }

    /**
     * Redirect if not an admin.
     */
    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::hasRole('admin')) {
            header('Location: ' . url('dashboard.php?error=unauthorized'));
            exit();
        }
    }

    /**
     * Redirect if not an agent or admin.
     */
    public static function requireAgent(): void
    {
        self::requireLogin();
        if (!self::hasRole('agent') && !self::hasRole('admin')) {
            header('Location: ' . url('dashboard.php?error=unauthorized'));
            exit();
        }
    }

    /**
     * Returns the current user's session data array.
     */
    public static function getUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Destroy the session (logout).
     */
    public static function logout(): void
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
}

// -------------------------------------------------------------------
// Backward-compatible procedural wrappers (used by existing view files)
// -------------------------------------------------------------------

function is_logged_in(): bool
{
    return Auth::isLoggedIn();
}

function has_role(string $role_name): bool
{
    return Auth::hasRole($role_name);
}

function require_login(): void
{
    Auth::requireLogin();
}

function require_admin(): void
{
    Auth::requireAdmin();
}

function require_agent(): void
{
    Auth::requireAgent();
}

function get_user(): ?array
{
    return Auth::getUser();
}
