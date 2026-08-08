<?php

declare(strict_types=1);

use App\Controllers\InstructorController;
use App\Controllers\LessonController;

/*
|--------------------------------------------------------------------------
| Instructor Routes — all protected by InstructorMiddleware
|--------------------------------------------------------------------------
*/

$router = $app->router();

$router->get('/instructor/dashboard',    [InstructorController::class, 'dashboard']);
$router->get('/instructor/courses',      [InstructorController::class, 'courses']);
$router->get('/instructor/courses/edit', [InstructorController::class, 'editCourse']);
$router->post('/instructor/courses/edit',[InstructorController::class, 'updateCourse']);
$router->get('/instructor/create-course',[InstructorController::class, 'createCourse']);
// Handle course creation POST
$router->post('/instructor/create-course',[InstructorController::class, 'storeCourse']);
$router->post('/instructor/courses/delete',[InstructorController::class, 'deleteCourse']);

$router->get('/instructor/curriculum',                            [LessonController::class, 'curriculum']);
$router->get('/instructor/curriculum/lesson/edit',                [LessonController::class, 'editLesson']);
$router->post('/instructor/curriculum/section/create',            [LessonController::class, 'createSection']);
$router->post('/instructor/curriculum/module/quiz/save',          [LessonController::class, 'saveModuleQuiz']);
$router->get('/instructor/curriculum/quiz/edit',                 [LessonController::class, 'editQuiz']);
$router->post('/instructor/curriculum/quiz/update',              [LessonController::class, 'updateQuiz']);
$router->post('/instructor/curriculum/section/delete',            [LessonController::class, 'deleteSection']);
$router->post('/instructor/curriculum/section/rename',            [LessonController::class, 'renameSection']);
$router->post('/instructor/curriculum/lesson/create',             [LessonController::class, 'createLesson']);
$router->post('/instructor/curriculum/lesson/update',             [LessonController::class, 'updateLesson']);
$router->post('/instructor/curriculum/lesson/delete',             [LessonController::class, 'deleteLesson']);
$router->post('/instructor/curriculum/sections/reorder',          [LessonController::class, 'reorderSections']);
$router->post('/instructor/curriculum/lessons/reorder',           [LessonController::class, 'reorderLessons']);

// Lesson Notes Routes
$router->post('/instructor/lesson/:lesson_id/note/create',        [LessonController::class, 'createNote']);
$router->post('/instructor/lesson/:lesson_id/note/:note_id/delete',[LessonController::class, 'deleteNote']);
$router->post('/instructor/lesson/:lesson_id/note/:note_id/toggle',[LessonController::class, 'togglePinNote']);

// Lesson Resources Routes
$router->post('/instructor/lesson/:lesson_id/resource/file',      [LessonController::class, 'addFileResource']);
$router->post('/instructor/lesson/:lesson_id/resource/url',       [LessonController::class, 'addUrlResource']);
$router->post('/instructor/lesson/:lesson_id/resource/:resource_id/delete',[LessonController::class, 'deleteResource']);

// Lesson Blocks (Learning Blocks) - Instructor builder endpoints (AJAX)
use App\Controllers\LessonBlockController;
$router->get('/instructor/lesson/:lesson_id/blocks',              [LessonBlockController::class, 'list']);
$router->post('/instructor/lesson/:lesson_id/blocks',             [LessonBlockController::class, 'create']);
$router->post('/instructor/lesson/:lesson_id/blocks/reorder',     [LessonBlockController::class, 'reorder']);
$router->post('/instructor/lesson/block/:id/update',              [LessonBlockController::class, 'update']);
$router->post('/instructor/lesson/block/:id/delete',              [LessonBlockController::class, 'delete']);
$router->post('/instructor/lesson/block/:id/duplicate',           [LessonBlockController::class, 'duplicate']);
$router->get('/instructor/lesson/block/:id',                      [LessonBlockController::class, 'show']);

$router->get('/instructor/students',     [InstructorController::class, 'students']);
$router->get('/instructor/course-progress',[InstructorController::class, 'courseProgress']);
$router->get('/instructor/profile',      [InstructorController::class, 'profile']);
$router->post('/instructor/profile',     [InstructorController::class, 'updateProfile']);
$router->get('/instructor/settings',     [InstructorController::class, 'settings']);
$router->post('/instructor/settings',    [InstructorController::class, 'updateSettings']);
