<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Session;

/**
 * AuthMiddleware
 * -------------
 * Ensures the user is authenticated.
 * Call handle() at the top of any protected controller method.
 * Unauthenticated users are redirected to /login.
 */
class AuthMiddleware
{
    public static function handle(): void
    {
        if (!Auth::check()) {
            Session::flash('error', 'Please log in to continue.');
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }
}
