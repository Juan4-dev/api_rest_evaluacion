<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ProyectoController;

Route::prefix('v1')->group(function () {

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

    Route::get('/roles', [RolController::class, 'index']);

    Route::get('/roles/{id}', [RolController::class, 'show'])
        ->whereNumber('id');

    Route::post('/roles', [RolController::class, 'store']);

    Route::put('/roles/{id}', [RolController::class, 'update'])
        ->whereNumber('id');

    Route::delete('/roles/{id}', [RolController::class, 'destroy'])
        ->whereNumber('id');

    Route::get('/usuarios', [UsuarioController::class, 'index']);

    Route::get('/usuarios/{id}', [UsuarioController::class, 'show'])
        ->whereNumber('id');

    Route::post('/usuarios', [UsuarioController::class, 'store']);

    Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])
        ->whereNumber('id');

    Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])
        ->whereNumber('id');


    Route::get('/proyectos', [ProyectoController::class, 'index']);

    Route::get('/proyectos/{id}', [ProyectoController::class, 'show'])
        ->whereNumber('id');

    Route::post('/proyectos', [ProyectoController::class, 'store']);

    Route::put('/proyectos/{id}', [ProyectoController::class, 'update'])
        ->whereNumber('id');

    Route::delete('/proyectos/{id}', [ProyectoController::class, 'destroy'])
        ->whereNumber('id');

});