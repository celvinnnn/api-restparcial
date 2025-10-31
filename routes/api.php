<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ReporteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('register', [AuthController::class, 'register']);

Route::post('login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('products', ProductController::class);

    Route::apiResource('pacientes', PacienteController::class);

    Route::apiResource('doctores', DoctorController::class);

    Route::apiResource('citas', CitaController::class);

// RUTAS DE REPORTES
    Route::prefix('reportes')->group(function () {
        // GET /api/reportes/citas-por-estado -> Reporte de citas
        Route::get('citas-por-estado', [ReporteController::class, 'citasPorEstado']);

        // GET /api/reportes/citas-por-doctor -> Reporte por doctor
        Route::get('citas-por-doctor', [ReporteController::class, 'citasPorDoctor']);
    });

});
