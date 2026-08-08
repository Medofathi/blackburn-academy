<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\CertificateController;

/*
|--------------------------------------------------------------------------
| Admin Routes — all protected by AdminMiddleware inside the controller
|--------------------------------------------------------------------------
*/

$router = $app->router();

/* Dashboard */
$router->get('/admin/dashboard',        [AdminController::class, 'dashboard']);

/* Users */
$router->get('/admin/users',            [AdminController::class, 'users']);
$router->post('/admin/users',           [AdminController::class, 'storeUser']);
$router->post('/admin/users/update',    [AdminController::class, 'updateUser']);
$router->post('/admin/users/delete',    [AdminController::class, 'deleteUser']);

/* Recycle Bin */
$router->get('/admin/recycle-bin',      [AdminController::class, 'recycleBin']);
$router->post('/admin/recycle-bin/restore',          [AdminController::class, 'restoreUser']);
$router->post('/admin/recycle-bin/permanently-delete', [AdminController::class, 'permanentlyDeleteUser']);

/* Students */
$router->get('/admin/students',         [AdminController::class, 'students']);

/* Instructors */
$router->get('/admin/instructors',      [AdminController::class, 'instructors']);

/* Courses */
$router->get('/admin/courses',          [AdminController::class, 'courses']);
$router->get('/admin/courses/edit',     [AdminController::class, 'editCourse']);
$router->post('/admin/courses',         [AdminController::class, 'storeCourse']);
$router->post('/admin/courses/update',  [AdminController::class, 'updateCourse']);
$router->post('/admin/courses/delete',  [AdminController::class, 'deleteCourse']);

/* Categories */
$router->get('/admin/categories',       [AdminController::class, 'categories']);
$router->post('/admin/categories',      [AdminController::class, 'storeCategory']);
$router->post('/admin/categories/delete',[AdminController::class, 'deleteCategory']);

/* Certificates */
$router->get('/admin/certificates', [CertificateController::class, 'adminIndex']);
$router->post('/admin/certificates/revoke', [CertificateController::class, 'revoke']);
$router->post('/admin/certificates/restore', [CertificateController::class, 'restore']);

/* Reports */
$router->get('/admin/reports',          [AdminController::class, 'reports']);

/* Settings */
$router->get('/admin/settings',         [AdminController::class, 'settings']);
$router->post('/admin/settings',        [AdminController::class, 'saveSettings']);

/* Profile */
$router->get('/admin/profile',          [AdminController::class, 'profile']);
$router->post('/admin/profile',         [AdminController::class, 'updateProfile']);
