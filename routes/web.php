<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Authentication routes
Route::get('/', [AuthController::class, 'index']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes group
Route::middleware(['web'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Employee routes
    Route::resource('employees', EmployeeController::class);
    
    // Department routes
    Route::resource('departments', DepartmentController::class);
    
    // Payroll routes
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::get('/payroll/batches/create', [PayrollController::class, 'createBatch'])->name('payroll.batches.create');
    Route::post('/payroll/batches', [PayrollController::class, 'storeBatch'])->name('payroll.batches.store');
    Route::get('/payroll/salaries/create', [PayrollController::class, 'createSalary'])->name('payroll.salaries.create');
    Route::post('/payroll/salaries', [PayrollController::class, 'storeSalary'])->name('payroll.salaries.store');
    
    // Additional routes for HRMS modules
    Route::get('/attendance', function () {
        return view('attendance.index');
    })->name('attendance.index');
    
    Route::get('/leaves', function () {
        return view('leaves.index');
    })->name('leaves.index');
    
    Route::get('/notifications', function () {
        return view('notifications.index');
    })->name('notifications.index');
    
    Route::get('/settings', function () {
        return view('settings.index');
    })->name('settings.index');
});

// Health check endpoint
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now(),
        'version' => config('app.version', '1.0.0')
    ]);
});