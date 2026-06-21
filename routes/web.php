<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController; 
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\QueueController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Utama (Langsung nampilin Login)
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Register
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Forgot Password
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// ════ Group Route yang Wajib Login Auth ════
Route::middleware('auth')->group(function () {
    
    // Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Queue (Antrean Laundry)
    Route::post('/queue/store', [DashboardController::class, 'storeQueue'])->name('queue.store');
    Route::post('/queue/assign', [DashboardController::class, 'assignQueue'])->name('queue.assign');
    Route::post('/queue/auto-assign', [DashboardController::class, 'autoAssign'])->name('queue.auto-assign');
    Route::delete('/queue/delete/{id}', [DashboardController::class, 'destroyQueue'])->name('queue.delete');

    // Mesin
    Route::post('/mesin/selesai/{mesin}', [DashboardController::class, 'selesaikanMesin'])->name('mesin.selesai');

    // Users Management
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/toggle-member', [UserController::class, 'toggleMember'])->name('users.toggle-member');

    // Menu Sidebar Lainnya
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
   Route::get('/settings',           [SettingController::class, 'index'])->name('settings');
Route::post('/settings/profile',  [SettingController::class, 'updateProfile'])->name('settings.profile');
Route::post('/settings/password', [SettingController::class, 'changePassword'])->name('settings.password');

});