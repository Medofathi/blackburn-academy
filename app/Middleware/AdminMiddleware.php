<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Session;

/**
 * AdminMiddleware
 * ---------------
 * Ensures the authenticated user is an Administrator (role_id = 1).
 * Non-admins receive a 403 Forbidden response.
 */
class AdminMiddleware
{
    public static function handle(): void
    {
        /* Step 1 — must be logged in */
        AuthMiddleware::handle();

        /* Step 2 — must be admin */
        if (!Auth::isAdmin()) {
            http_response_code(403);
            require BASE_PATH . '/app/Views/errors/403.php';
            exit;
        }
    }
}
