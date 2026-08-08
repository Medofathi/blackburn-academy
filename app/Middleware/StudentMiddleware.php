<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;

/**
 * StudentMiddleware
 * -----------------
 * Ensures the authenticated user is a Student (role_id = 3).
 * Non-students receive a 403 Forbidden response.
 */
class StudentMiddleware
{
    public static function handle(): void
    {
        /* Step 1 — must be logged in */
        AuthMiddleware::handle();

        /* Step 2 — must be student */
        if (!Auth::isStudent()) {
            http_response_code(403);
            require BASE_PATH . '/app/Views/errors/403.php';
            exit;
        }
    }
}
