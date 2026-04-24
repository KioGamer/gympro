<?php

namespace App\Core;

/**
 * Gestión segura de sesiones.
 */
class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $appConfig = require __DIR__ . '/../../config/app.php';

            ini_set('session.cookie_httponly', '1');
            ini_set('session.cookie_samesite', 'Strict');
            ini_set('session.use_strict_mode', '1');
            ini_set('session.gc_maxlifetime', (string)$appConfig['security']['session_lifetime']);

            if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
                ini_set('session.cookie_secure', '1');
            }

            session_start();
        }
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function destroy(): void
    {
        session_unset();
        session_destroy();
    }

    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    /**
     * Flash messages (solo disponible una vez).
     */
    public static function flash(string $key, mixed $value): void
    {
        $_SESSION['_flash'][$key] = $value;
    }

    public static function getFlash(string $key, mixed $default = null): mixed
    {
        $value = $_SESSION['_flash'][$key] ?? $default;
        unset($_SESSION['_flash'][$key]);
        return $value;
    }

    /**
     * Genera y valida token CSRF.
     */
    public static function generateCsrf(): string
    {
        $token = bin2hex(random_bytes(32));
        $_SESSION['_csrf_token'] = $token;
        $_SESSION['_csrf_time']  = time();
        return $token;
    }

    public static function validateCsrf(string $token): bool
    {
        $appConfig = require __DIR__ . '/../../config/app.php';

        if (empty($_SESSION['_csrf_token'])) {
            return false;
        }

        $elapsed = time() - ($_SESSION['_csrf_time'] ?? 0);
        if ($elapsed > $appConfig['security']['csrf_token_lifetime']) {
            return false;
        }

        return hash_equals($_SESSION['_csrf_token'], $token);
    }
}
