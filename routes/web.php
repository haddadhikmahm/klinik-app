<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return redirect()->route('home');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [DashboardController::class, 'home'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Patients
    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
    Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');

    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');

    // Examinations
    Route::get('/examinations', [ExaminationController::class, 'index'])->name('examinations.index');
    Route::post('/examinations/{appointment}/process', [ExaminationController::class, 'process'])->name('examinations.process');
    Route::get('/examinations/{appointment}/examine', [ExaminationController::class, 'examine'])->name('examinations.examine');
    Route::post('/examinations/{appointment}', [ExaminationController::class, 'store'])->name('examinations.store');

    // Pharmacy & Payment Workflow
    Route::get('/pharmacy', [PharmacyController::class, 'index'])->name('pharmacy.index');
    Route::get('/pharmacy/{appointment}/checkout', [PharmacyController::class, 'checkout'])->name('pharmacy.checkout');
    Route::post('/pharmacy/{appointment}/payment', [PharmacyController::class, 'processPayment'])->name('pharmacy.payment');
    Route::get('/pharmacy/{appointment}/receipt', [PharmacyController::class, 'receipt'])->name('pharmacy.receipt');
    Route::get('/pharmacy/{appointment}/sick-note', [PharmacyController::class, 'sickNote'])->name('pharmacy.sickNote');
    Route::post('/pharmacy/{appointment}/sick-note', [PharmacyController::class, 'storeSickNote'])->name('pharmacy.storeSickNote');
});
