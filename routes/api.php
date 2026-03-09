<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;

// Public routes here if needed

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Pendaftaran
    Route::post('/patients', [PatientController::class, 'store']);
    Route::get('/patients', [PatientController::class, 'index']);

    // Antrean
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::put('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus']);

    // Pemeriksaan Dokter
    Route::post('/appointments/{appointment}/examination', [ExaminationController::class, 'store']);

    // Farmasi / Pembayaran
    Route::post('/appointments/{appointment}/transaction', [TransactionController::class, 'store']);

    // Dashboard Data
    Route::get('/dashboard', [DashboardController::class, 'index']);
});
