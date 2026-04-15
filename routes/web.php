<?php
// routes/web.php

use App\Http\Router;
use App\Controllers\HomeController;
use App\Controllers\UserController;

/** @var Router $router */

// مسارات الصفحة الرئيسية
$router->get('/', [HomeController::class, 'index']);

// مسارات المستخدمين
$router->post('/users', [UserController::class, 'store']);
$router->get('/users/{id}', [UserController::class, 'show']);
// نستخدم {name} كمتغير ديناميكي
$router->get('/hello/{name}', [HomeController::class, 'greet']);
/*
$router->put('/users/{id}', [UserController::class, 'update']);
$router->delete('/users/{id}', [UserController::class, 'destroy']);*/