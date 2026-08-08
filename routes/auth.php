<?php

declare(strict_types=1);

use App\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

$router = $app->router();

/* Login */
$router->get('/login',  [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);

/* Register */
$router->get('/register',  [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);

/* Logout */
$router->get('/logout', [AuthController::class, 'logout']);
