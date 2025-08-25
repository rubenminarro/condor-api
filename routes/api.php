<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::post('/generar_token', [AuthController::class, 'generarToken']);

Route::middleware('auth:sanctum')->group(function () {
    //Route::get('/posts', [PostController::class, 'index']);
});
