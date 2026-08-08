<?php

namespace App\Core;

use App\Models\User;

class Auth
{
    /**
     * Login User
     */
    public static function login(array $user): void
    {
        Session::set('auth', [
            'id'         => $user['id'],
            'role_id'    => $user['role_id'],
            'first_name' => $user['first_name'],
            'last_name'  => $user['last_name'],
            'email'      => $user['email']
        ]);
    }

    /**
     * Logout
     */
    public static function logout(): void
    {
        Session::remove('auth');
    }

    /**
     * Check Login
     */
    public static function check(): bool
    {
        return Session::has('auth');
    }

    /**
     * Current User
     */
    public static function user(): ?array
    {
        return Session::get('auth');
    }

    /**
     * Current User ID
     */
    public static function id(): ?int
    {
        $user = self::user();

        return isset($user['id']) ? (int)$user['id'] : null;
    }

    /**
     * Role ID
     */
    public static function role(): ?int
    {
        $user = self::user();

        return isset($user['role_id']) ? (int)$user['role_id'] : null;
    }

    /**
     * User Full Name
     */
    public static function name(): string
    {
        $user = self::user();

        if (!$user) {
            return '';
        }

        return $user['first_name'].' '.$user['last_name'];
    }

    /**
     * User Email
     */
    public static function email(): string
    {
        return self::user()['email'] ?? '';
    }

    /**
     * Is Admin
     */
    public static function isAdmin(): bool
    {
        return self::role() === 1;
    }

    /**
     * Is Instructor
     */
    public static function isInstructor(): bool
    {
        return self::role() === 2;
    }

    /**
     * Is Student
     */
    public static function isStudent(): bool
    {
        return self::role() === 3;
    }

    /**
     * Require Login
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {

            header('Location: '.BASE_URL.'/login');

            exit;
        }
    }

    /**
     * Require Admin
     */
    public static function requireAdmin(): void
    {
        self::requireLogin();

        if (!self::isAdmin()) {

            http_response_code(403);

            exit('403 Forbidden');
        }
    }

    /**
     * Require Instructor
     */
    public static function requireInstructor(): void
    {
        self::requireLogin();

        if (!self::isInstructor()) {

            http_response_code(403);

            exit('403 Forbidden');
        }
    }

    /**
     * Require Student
     */
    public static function requireStudent(): void
    {
        self::requireLogin();

        if (!self::isStudent()) {

            http_response_code(403);

            exit('403 Forbidden');
        }
    }

    /**
     * Attempt Login
     */
    public static function attempt(string $email, string $password): bool
    {
        $userModel = new User();

        $user = $userModel->findByEmail($email);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        self::login($user);

        return true;
    }

    /* ── Remember Me ────────────────────────────────────────── */

    /**
     * Generate secure remember token
     */
    public static function generateRememberToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    /**
     * Hash remember token before storing
     */
    public static function hashRememberToken(string $token): string
    {
        return hash('sha256', $token);
    }

    /**
     * Set remember me cookie
     */
    public static function setRememberCookie(string $hashedToken, int $expiryDays = 30): void
    {
        setcookie(
            'remember_token',
            $hashedToken,
            [
                'expires' => time() + (86400 * $expiryDays),
                'path' => '/',
                'httponly' => true,
                'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'samesite' => 'Lax',
            ]
        );
    }

    /**
     * Get remember token from cookie
     */
    public static function getRememberTokenFromCookie(): ?string
    {
        return $_COOKIE['remember_token'] ?? null;
    }

    /**
     * Clear remember cookie
     */
    public static function clearRememberCookie(): void
    {
        setcookie('remember_token', '', ['expires' => time() - 3600]);
    }

    /**
     * Login user from remember token
     */
    public static function loginFromRememberToken(string $hashedToken): bool
    {
        $userModel = new User();
        $user = $userModel->findByRememberToken($hashedToken);

        if (!$user || $user['deleted_at'] !== null) {
            return false;
        }

        self::login($user);
        return true;
    }

    /* ── Timezone & Language ────────────────────────────────– */

    /**
     * Get user's timezone
     */
    public static function timezone(): string
    {
        $user = self::user();
        return $user['timezone'] ?? 'UTC';
    }

    /**
     * Get user's preferred language
     */
    public static function language(): string
    {
        $user = self::user();
        return $user['preferred_language'] ?? 'en';
    }

    /**
     * Update user timezone
     */
    public static function setTimezone(string $timezone): bool
    {
        if (!self::check()) {
            return false;
        }

        $userModel = new User();
        $result = $userModel->updateTimezone((int) self::id(), $timezone);

        if ($result) {
            $user = self::user();
            $user['timezone'] = $timezone;
            Session::set('auth', $user);
        }

        return $result;
    }

    /**
     * Update user language preference
     */
    public static function setLanguage(string $language): bool
    {
        if (!self::check()) {
            return false;
        }

        $userModel = new User();
        $result = $userModel->updatePreferredLanguage((int) self::id(), $language);

        if ($result) {
            $user = self::user();
            $user['preferred_language'] = $language;
            Session::set('auth', $user);
        }

        return $result;
    }

    /* ── Two-Factor Authentication ──────────────────────────– */

    /**
     * Check if 2FA is enabled for current user
     */
    public static function hasTwoFactor(): bool
    {
        $user = self::user();
        return $user && (int)($user['two_factor_enabled'] ?? 0) === 1;
    }

    /* ── Account Status ─────────────────────────────────────── */

    /**
     * Check if user account is locked
     */
    public static function isLocked(): bool
    {
        if (!self::check()) {
            return false;
        }

        $userModel = new User();
        return $userModel->isAccountLocked((int) self::id());
    }

    /**
     * Get failed login attempts
     */
    public static function failedLoginAttempts(): int
    {
        $user = self::user();
        return (int)($user['failed_login_attempts'] ?? 0);
    }
}