<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

// Arahkan halaman utama langsung ke Login Admin
Route::get('/', function () {
    return redirect('/admin/login');
});

// Route Login & Dashboard Admin Utama
Route::get('/admin/login', [AdminController::class, 'showLogin']);
Route::post('/admin/login', [AdminController::class, 'login']);
Route::get('/admin/logout', [AdminController::class, 'logout']);

Route::get('/admin/dashboard', [AdminController::class, 'index']);
Route::post('/admin/store', [AdminController::class, 'store']);
Route::post('/admin/update/{id}', [AdminController::class, 'update']);
Route::post('/admin/request-otp', [AdminController::class, 'requestOtp']);
Route::post('/admin/verify-otp', [AdminController::class, 'verifyOtp']);
Route::get('/admin/send-link/{id}', [AdminController::class, 'sendLoginLink']);