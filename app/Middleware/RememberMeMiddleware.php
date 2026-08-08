<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Models\User;

class RememberMeMiddleware
{
    /**
     * Check for valid remember token in cookie and auto-login if valid
     */
    public static function handle(): void
    {
        /* Skip if already logged in */
        if (Auth::check()) {
            return;
        }

        /* Check for remember token cookie */
        $token = Auth::getRememberTokenFromCookie();
        if (empty($token)) {
            return;
        }

        /* Try to login with remember token */
        if (Auth::loginFromRememberToken($token)) {
            return;
        }

        /* Token is invalid — clear the cookie */
        Auth::clearRememberCookie();
    }
}
