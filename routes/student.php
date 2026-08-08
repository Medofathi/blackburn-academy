<?php

declare(strict_types=1);

use App\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| Student Routes
| All routes require the user to be logged in (checked inside controller).
|--------------------------------------------------------------------------
*/

$router = $app->router();

/* Dashboard */
$router->get('/student/dashboard',    [StudentController::class, 'dashboard']);

/* My Courses */
$router->get('/student/my-courses',   [StudentController::class, 'myCourses']);

/* Certificates */
$router->get('/student/certificates', [StudentController::class, 'certificates']);
$router->post('/student/certificates/issue', [StudentController::class, 'issueCertificate']);

/* Wishlist */
$router->get('/student/wishlist',     [StudentController::class, 'wishlist']);

/* Quizzes and grades */
$router->get('/student/quizzes',      [StudentController::class, 'quizzes']);
$router->get('/student/grades',       [StudentController::class, 'grades']);

/* Assignments */
$router->get('/student/assignments',  [StudentController::class, 'assignments']);

/* Downloads */
$router->get('/student/downloads',    [StudentController::class, 'downloads']);

/* Notifications */
$router->get('/student/notifications',[StudentController::class, 'notifications']);

/* Profile */
$router->get('/student/profile',      [StudentController::class, 'profile']);
$router->post('/student/profile',     [StudentController::class, 'updateProfile']);

/* My Notes (Personal Notes) */
$router->get('/student/notes',        [StudentController::class, 'myNotes']);
$router->post('/student/notes/:id/delete', [StudentController::class, 'deleteNote']);

/* Settings */
$router->get('/student/settings',     [StudentController::class, 'settings']);
$router->post('/student/settings',    [StudentController::class, 'updateSettings']);
