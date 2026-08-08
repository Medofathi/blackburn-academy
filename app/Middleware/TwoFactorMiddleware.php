<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Session;

/**
 * Two-Factor Authentication Middleware
 * 
 * This middleware handles 2FA verification.
 * Currently prepared for future OTP/authenticator app implementation.
 * 
 * Usage:
 *   After user is authenticated, check if they have 2FA enabled.
 *   If enabled, redirect to 2FA verification page.
 *   Verify code and complete login.
 */
class TwoFactorMiddleware
{
    /**
     * Check if 2FA is enabled for the user and needs verification
     */
    public static function handle(): void
    {
        if (!Auth::check()) {
            return;
        }

        $user = Auth::user();
        
        /* If user doesn't have 2FA enabled, skip this middleware */
        if (!isset($user['two_factor_enabled']) || (int)$user['two_factor_enabled'] !== 1) {
            return;
        }

        /* Check if 2FA has already been verified in this session */
        if (Session::has('two_factor_verified')) {
            return;
        }

        /* User needs to verify 2FA — redirect to verification page */
        /* This would be implemented when OTP/authenticator support is added */
        /* For now, this is prepared for future use */
    }

    /**
     * Mark 2FA as verified for this session
     */
    public static function verify(): void
    {
        Session::set('two_factor_verified', true);
    }

    /**
     * Check if user is 2FA verified
     */
    public static function isVerified(): bool
    {
        return Session::has('two_factor_verified');
    }

    /**
     * Require 2FA verification
     */
    public static function require(): void
    {
        if (!self::isVerified()) {
            header('Location: ' . BASE_URL . '/auth/two-factor');
            exit;
        }
    }
}
