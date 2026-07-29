<?php

namespace App\Core;

use App\Entity\User;

/**
 * Session management and login handling (replacement for Spring Security Config).
 */
class Auth
{
    private static bool $started = false;
    private static array $securityConfig = [];

    public static function start(): void
    {
        if (self::$started) {
            return;
        }

        self::$securityConfig = require BASE_PATH . '/config/security.php';

        if (session_status() === PHP_SESSION_NONE) {
            session_name(self::$securityConfig['session_name'] ?? 'task_tracker_session');
            session_start();
        }

        self::$started = true;
    }

    public static function login(User $user): void
    {
        // Regenerate the session id on login to prevent Session Fixation/Hijacking
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user->id;
        $_SESSION['username'] = $user->username;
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
        return isset($_SESSION['user_id']);
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public static function username(): ?string
    {
        return $_SESSION['username'] ?? null;
    }

    public static function csrfFieldName(): string
    {
        return self::$securityConfig['csrf_token_name'] ?? 'csrf_token';
    }

    public static function csrfToken(): string
    {
        $field = self::csrfFieldName();

        if (empty($_SESSION[$field])) {
            $_SESSION[$field] = bin2hex(random_bytes(32));
        }

        return $_SESSION[$field];
    }

    /**
     * @throws \RuntimeException when CSRF token verification fails
     */
    public static function verifyCsrf(?string $token): void
    {
        $field = self::csrfFieldName();
        $expected = $_SESSION[$field] ?? null;

        if (!$expected || !$token || !hash_equals($expected, $token)) {
            throw new \RuntimeException('Your session has expired, please try again.');
        }
    }
}
