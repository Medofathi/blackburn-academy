<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\AboutController;
use App\Controllers\ContactController;
use App\Controllers\CourseController;
use App\Controllers\CertificateController;
use App\Controllers\ActivityController;
use App\Controllers\ProfileController;
use App\Controllers\SearchController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

$router = $app->router();

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/
$router->get('/', [HomeController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Courses
|--------------------------------------------------------------------------
*/
$router->get('/courses',        [CourseController::class, 'index']);
$router->get('/course',         [CourseController::class, 'show']);
$router->post('/course/enroll', [CourseController::class, 'enroll']);
$router->get('/categories',     [CourseController::class, 'categoriesIndex']);
$router->get('/my-courses',     [CourseController::class, 'myCourses']);
$router->get('/lesson',         [CourseController::class, 'lesson']);
$router->post('/lesson/progress', [CourseController::class, 'markProgress']);
$router->post('/lesson/quiz/submit', [CourseController::class, 'submitQuiz']);
$router->post('/lesson/activity/save', [ActivityController::class, 'save']);
$router->post('/lesson/activity/reset', [ActivityController::class, 'reset']);
$router->post('/lesson/ai', [CourseController::class, 'lessonAi']);
// Personal notes saved by students for lessons
$router->post('/lesson/:lesson_id/personal-note', [CourseController::class, 'savePersonalNote']);

/* Certificates */
$router->get('/certificate', [CertificateController::class, 'show']);
$router->get('/certificate/verify', [CertificateController::class, 'verify']);

/*
|--------------------------------------------------------------------------
| Search
|--------------------------------------------------------------------------
*/
$router->get('/search', [SearchController::class, 'index']);

/*
|--------------------------------------------------------------------------
| About
|--------------------------------------------------------------------------
*/
$router->get('/about', [AboutController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Contact
|--------------------------------------------------------------------------
*/
$router->get('/contact',  [ContactController::class, 'index']);
$router->post('/contact', [ContactController::class, 'send']);

/*
|--------------------------------------------------------------------------
| Static / Legal Pages
|--------------------------------------------------------------------------
*/
$router->get('/privacy', [HomeController::class, 'privacy']);
$router->get('/terms',   [HomeController::class, 'terms']);
$router->get('/faq',     [HomeController::class, 'faq']);

/*
|--------------------------------------------------------------------------
| Profile & Account Settings (shared — all roles)
|--------------------------------------------------------------------------
*/
$router->get('/profile',           [ProfileController::class, 'redirect']);
$router->get('/account-settings',  [ProfileController::class, 'showAccountSettings']);
$router->post('/account-settings', [ProfileController::class, 'updateAccountSettings']);
