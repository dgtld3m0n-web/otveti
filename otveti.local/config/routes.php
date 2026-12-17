<?php
declare(strict_types=1);

/** @var App\Core\Router $router */

// Авторизация
$router->get('/login',           [App\Controllers\AuthController::class, 'showLogin']);
$router->post('/login',          [App\Controllers\AuthController::class, 'login']);
$router->get('/register',        [App\Controllers\AuthController::class, 'showRegister']);
$router->post('/register',       [App\Controllers\AuthController::class, 'register']);
$router->post('/logout',         [App\Controllers\AuthController::class, 'logout']);

// Формы (личный кабинет)
$router->get('/',                [App\Controllers\FormController::class, 'index']);
$router->get('/forms/create',    [App\Controllers\FormController::class, 'create']);
$router->post('/api/forms',      [App\Controllers\FormController::class, 'store']);

// Прохождение и ответы
$router->get('/forms/{id}',          [App\Controllers\FormController::class, 'render']);
$router->post('/forms/{id}/submit',  [App\Controllers\ResponseController::class, 'store']);
$router->get('/forms/{id}/responses',[App\Controllers\ResponseController::class, 'index']);