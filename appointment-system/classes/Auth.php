<?php
/**
 * Auth - handles login, logout, session identity and role checks.
 */
class Auth
{
    /** Attempt to log a user in. Returns true on success. */
    public static function attempt(string $username, string $password): bool
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT id, full_name, username, password_hash, role, status FROM users WHERE username = :u OR email = :e LIMIT 1'
        );
        $stmt->execute([
            'u' => $username,
            'e' => $username
        ]);
        $user = $stmt->fetch();

        if (!$user || $user['status'] !== 'active') {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        // Regenerate session id on privilege change to prevent session fixation.
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'        => $user['id'],
            'full_name' => $user['full_name'],
            'username'  => $user['username'],
            'role'      => $user['role'],
        ];

        $update = Database::getConnection()->prepare('UPDATE users SET last_login = NOW() WHERE id = :id');
        $update->execute(['id' => $user['id']]);

        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return $_SESSION['user']['id'] ?? null;
    }

    public static function isAdmin(): bool
    {
        return self::check() && $_SESSION['user']['role'] === 'admin';
    }

    /** Call at the top of every protected page. */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect(APP_URL . '/login.php');
        }
    }

    /** Call at the top of admin-only pages. */
    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            die('Access denied: administrator privileges are required for this page.');
        }
    }
}