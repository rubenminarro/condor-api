<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientesController;

Route::post('/generar-token', [AuthController::class, 'generarToken']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/cliente', [ClientesController::class, 'obtenerDatosClientes']);
});
