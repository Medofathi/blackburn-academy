<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;

/**
 * GuestMiddleware
 * ---------------
 * Ensures the current visitor is NOT logged in.
 * Used on /login and /register to redirect already-authenticated
 * users straight to their dashboard instead of showing the form.
 */
class GuestMiddleware
{
    public static function handle(): void
    {
        if (Auth::check()) {
            $url = match (Auth::role()) {
                1       => BASE_URL . '/admin/dashboard',
                2       => BASE_URL . '/instructor/dashboard',
                default => BASE_URL . '/student/dashboard',
            };
            header('Location: ' . $url);
            exit;
        }
    }
}
