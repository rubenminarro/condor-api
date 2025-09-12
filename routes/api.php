<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientesController;
use App\Http\Controllers\Api\PresupuestosController;

Route::post('/generar-token', [AuthController::class, 'generarToken']);

Route::middleware('auth:sanctum')->group(function () {
    /*Testeo*/
    Route::post('/cliente/', [ClientesController::class, 'obtenerDatosClientes']);

    /*Presupuestador*/
    Route::prefix('presupuestos/{presupuestoId}')->group(function () {
        Route::put('/aprobar-presupuesto', [PresupuestosController::class, 'aprobarPresupuesto']);
        Route::put('/reabrir-presupuesto', [PresupuestosController::class, 'reabrirPresupuesto']);
        Route::put('/poner-espera-presupuesto', [PresupuestosController::class, 'ponerEsperaPresupuesto']);
    });
    
});
