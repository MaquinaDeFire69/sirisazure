<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

// Ruta pública para loguearse
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas
Route::middleware("auth:sanctum")->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

});