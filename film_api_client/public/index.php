<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Router\Router;
use App\Controllers\FilmController;
use App\Controllers\DirectorController;
use App\Controllers\GenreController;
use App\Controllers\ActorController;

$router = new Router();

/* ── Film routes ── */
$router->get('/', [FilmController::class, 'index']);
$router->get('/films', [FilmController::class, 'index']);
$router->get('/films/create', [FilmController::class, 'create']);
$router->get('/films/{id}', [FilmController::class, 'show']);
$router->get('/films/{id}/edit', [FilmController::class, 'edit']);
$router->post('/films/store', [FilmController::class, 'store']);
$router->post('/films/{id}/update', [FilmController::class, 'update']);
$router->post('/films/{id}/delete', [FilmController::class, 'destroy']);

/* ── Resource routes ── */
$router->get('/directors', [DirectorController::class, 'index']);
$router->get('/genres', [GenreController::class, 'index']);
$router->get('/actors', [ActorController::class, 'index']);

/* ── Auth routes ── */
/*
 * $router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);
*/
/* ── Dispatch ── */
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

$router->resolve($method, $uri);
