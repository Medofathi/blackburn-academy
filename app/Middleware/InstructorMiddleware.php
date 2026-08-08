<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;

/**
 * InstructorMiddleware
 * --------------------
 * Ensures the authenticated user is an Instructor or Administrator.
 * Other roles receive a 403 Forbidden response.
 */
class InstructorMiddleware
{
    public static function handle(): void
    {
        /* Step 1 — must be logged in */
        AuthMiddleware::handle();

        /* Step 2 — must be instructor or administrator */
        if (!Auth::isInstructor() && !Auth::isAdmin()) {
            http_response_code(403);
            require BASE_PATH . '/app/Views/errors/403.php';
            exit;
        }
    }
}
