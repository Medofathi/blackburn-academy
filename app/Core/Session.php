<?php

namespace App\Core;

class Session
{
    /**
     * Start Session
     */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Set Session Value
     */
    public static function set(string $key, $value): void
    {
        self::start();

        $_SESSION[$key] = $value;
    }

    /**
     * Get Session Value
     */
    public static function get(string $key, $default = null)
    {
        self::start();

        return $_SESSION[$key] ?? $default;
    }

    /**
     * Check Session Key
     */
    public static function has(string $key): bool
    {
        self::start();

        return isset($_SESSION[$key]);
    }

    /**
     * Remove Session Key
     */
    public static function remove(string $key): void
    {
        self::start();

        unset($_SESSION[$key]);
    }

    /**
     * Destroy Session
     */
    public static function destroy(): void
    {
        self::start();

        $_SESSION = [];

        session_destroy();
    }

    /**
     * Flash Message
     */
    public static function flash(string $key, $value = null)
    {
        self::start();

        if ($value !== null) {
            $_SESSION['_flash'][$key] = $value;
            return;
        }

        $message = $_SESSION['_flash'][$key] ?? null;

        unset($_SESSION['_flash'][$key]);

        return $message;
    }

    /**
     * Store Old Input
     */
    public static function oldInput(array $data): void
    {
        self::set('_old', $data);
    }

    /**
     * Old Value
     */
    public static function old(string $key, $default = '')
    {
        $old = self::get('_old', []);

        return $old[$key] ?? $default;
    }

    /**
     * Clear Old Input
     */
    public static function clearOld(): void
    {
        self::remove('_old');
    }

    /**
     * Generate CSRF Token
     */
    public static function csrf(): string
    {
        self::start();

        if (!isset($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf'];
    }

    /**
     * Verify CSRF Token
     */
    public static function verifyCsrf(string $token): bool
    {
        self::start();

        return isset($_SESSION['_csrf']) &&
            hash_equals($_SESSION['_csrf'], $token);
    }
}