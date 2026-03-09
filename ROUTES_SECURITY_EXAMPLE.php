<?php

/**
 * CONTOH ROUTES DENGAN SECURITY IMPLEMENTATION
 *
 * Letakkan routes ini di routes/web.php
 */

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\Auth\RecoveryCodeController;
use Illuminate\Support\Facades\Route;

// ============================================================================
// PUBLIC ROUTES (Tanpa Authentication)
// ============================================================================

Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,15')->name('login.post');

    // 2FA Verification (temporary, sebelum fully authenticated)
    Route::get('/two-factor/verify', [TwoFactorController::class, 'showVerifyForm'])->name('two-factor.verify');
    Route::post('/two-factor/verify', [TwoFactorController::class, 'verify'])->name('two-factor.verify.post');
});

// ============================================================================
// PROTECTED ROUTES (Require Authentication)
// ============================================================================

Route::middleware(['auth', RequireTwoFactor::class])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // ========== 2FA Setup & Management ==========
    Route::get('/two-factor/setup', [TwoFactorController::class, 'showSetupForm'])->name('two-factor.setup');
    Route::post('/two-factor/setup', [TwoFactorController::class, 'confirm'])->name('two-factor.confirm');
    Route::post('/two-factor/disable', [TwoFactorController::class, 'disable'])->name('two-factor.disable');
    Route::post('/recovery-codes/use', [RecoveryCodeController::class, 'use'])->name('recovery-codes.use');
    Route::post('/recovery-codes/regenerate', [RecoveryCodeController::class, 'regenerate'])->name('recovery-codes.regenerate');

    // ========== PATIENT MANAGEMENT (Multiple Roles) ==========
    Route::middleware('permission:view_patients')->group(function () {
        Route::get('/patients', 'PatientController@index')->name('patients.index');
        Route::get('/patients/{patient}', 'PatientController@show')->name('patients.show');
    });

    Route::middleware('permission:create_patients')->group(function () {
        Route::get('/patients/create', 'PatientController@create')->name('patients.create');
        Route::post('/patients', 'PatientController@store')->name('patients.store');
    });

    Route::middleware('permission:edit_patients')->group(function () {
        Route::get('/patients/{patient}/edit', 'PatientController@edit')->name('patients.edit');
        Route::put('/patients/{patient}', 'PatientController@update')->name('patients.update');
    });

    Route::middleware('permission:delete_patients')->group(function () {
        Route::delete('/patients/{patient}', 'PatientController@destroy')->name('patients.destroy');
    });

    // ========== APPOINTMENT MANAGEMENT ==========
    Route::middleware('permission:view_appointments')->group(function () {
        Route::get('/appointments', 'AppointmentController@index')->name('appointments.index');
        Route::get('/appointments/queue-today', 'AppointmentController@queueToday')->name('appointments.queue-today');
    });

    Route::middleware('permission:create_appointments')->group(function () {
        Route::post('/appointments', 'AppointmentController@store')->name('appointments.store');
    });

    Route::middleware('permission:edit_appointments')->group(function () {
        Route::put('/appointments/{appointment}', 'AppointmentController@update')->name('appointments.update');
        Route::post('/appointments/{appointment}/call', 'AppointmentController@callPatient')->name('appointments.call');
    });

    // ========== MEDICAL RECORDS (DOKTER ONLY) ==========
    Route::middleware('role:dokter')->group(function () {
        Route::get('/medical-records', 'MedicalRecordController@index')->name('medical-records.index');
        Route::get('/medical-records/create', 'MedicalRecordController@create')->name('medical-records.create');
        Route::post('/medical-records', 'MedicalRecordController@store')->name('medical-records.store');
        Route::put('/medical-records/{record}', 'MedicalRecordController@update')->name('medical-records.update');

        // Prescriptions
        Route::post('/prescriptions', 'PrescriptionController@store')->name('prescriptions.store');
        Route::put('/prescriptions/{prescription}', 'PrescriptionController@update')->name('prescriptions.update');
    });

    // ========== PHARMACY & TRANSACTIONS (KASIR) ==========
    Route::middleware('role:kasir')->group(function () {
        // Medicines
        Route::get('/medicines', 'MedicineController@index')->name('medicines.index');
        Route::post('/medicines', 'MedicineController@store')->name('medicines.store');
        Route::put('/medicines/{medicine}', 'MedicineController@update')->name('medicines.update');

        // Transactions
        Route::get('/transactions', 'TransactionController@index')->name('transactions.index');
        Route::post('/transactions', 'TransactionController@store')->name('transactions.store');
        Route::post('/transactions/{transaction}/pay', 'TransactionController@pay')->name('transactions.pay');
        Route::get('/transactions/{transaction}/receipt', 'TransactionController@printReceipt')->name('transactions.receipt');
    });

    // ========== FINANCE & REPORTS (ADMIN ONLY) ==========
    Route::middleware('role:admin')->group(function () {
        Route::get('/finance/dashboard', 'FinanceController@dashboard')->name('finance.dashboard');
        Route::get('/finance/transactions-report', 'FinanceController@transactionsReport')->name('finance.transactions-report');
        Route::get('/finance/expenditures', 'ExpenditureController@index')->name('expenditures.index');
        Route::post('/finance/expenditures', 'ExpenditureController@store')->name('expenditures.store');
    });

    // ========== PAYROLL (ADMIN ONLY) ==========
    Route::middleware('role:admin')->group(function () {
        Route::get('/payroll/salaries', 'SalaryController@index')->name('salaries.index');
        Route::post('/payroll/salaries', 'SalaryController@store')->name('salaries.store');
        Route::get('/payroll/attendances', 'AttendanceController@index')->name('attendances.index');
        Route::post('/payroll/attendances/check-in', 'AttendanceController@checkIn')->name('attendances.check-in');
        Route::post('/payroll/attendances/check-out', 'AttendanceController@checkOut')->name('attendances.check-out');
    });

    // ========== USER & ROLE MANAGEMENT (ADMIN ONLY) ==========
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/users', 'UserController@index')->name('users.index');
        Route::get('/admin/users/create', 'UserController@create')->name('users.create');
        Route::post('/admin/users', 'UserController@store')->name('users.store');
        Route::put('/admin/users/{user}', 'UserController@update')->name('users.update');
        Route::delete('/admin/users/{user}', 'UserController@destroy')->name('users.destroy');

        Route::get('/admin/roles', 'RoleController@index')->name('roles.index');
        Route::post('/admin/roles/{user}/assign', 'RoleController@assign')->name('roles.assign');
    });

    // ========== AUDIT LOGS (ADMIN ONLY) ==========
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/activity-logs', 'ActivityLogController@index')->name('activity-logs.index');
        Route::get('/admin/login-attempts', 'LoginAttemptController@index')->name('login-attempts.index');
    });

    // ========== DASHBOARD ==========
    Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
});

// ============================================================================
// NOTES TENTANG MIDDLEWARE & PERMISSIONS
// ============================================================================

/**
 * MIDDLEWARE YANG TERSEDIA:
 *
 * 1. auth - Pastikan user sudah login
 * 2. role:admin - Pastikan user memiliki role 'admin'
 * 3. role:dokter - Pastikan user memiliki role 'dokter'
 * 4. permission:view_patients - Pastikan user memiliki permission 'view_patients'
 * 5. RequireTwoFactor - Pastikan user sudah verify 2FA (jika enabled)
 * 6. throttle:5,15 - Rate limiting (max 5 requests per 15 minutes)
 */

/**
 * CONTOH PENGGUNAAN DI CONTROLLER:
 *
 * public function index()
 * {
 *     // Method 1: Check di controller
 *     if (!auth()->user()->hasPermission('view_patients')) {
 *         abort(403);
 *     }
 *
 *     // Method 2: Menggunakan middleware di constructor
 *     $this->middleware('permission:view_patients');
 *
 *     // Method 3: Menggunakan authorize() method (jika punya Policy)
 *     $this->authorize('viewAny', Patient::class);
 * }
 */

/**
 * RECOVERY CODE FLOW:
 *
 * 1. User login dengan email & password
 * 2. Jika 2FA enabled, redirect ke 2FA verification page
 * 3. User bisa input:
 *    a. TOTP code dari Google Authenticator (6 digits)
 *    b. Recovery code dari backup (jika device hilang)
 * 4. Jika recovery code digunakan:
 *    - Kode dihapus dari database
 *    - User login
 *    - Muncul warning untuk regenerate recovery codes
 */
