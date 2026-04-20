<?php

use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [BorrowingController::class, 'dashboard']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::patch('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    Route::get('/borrowings', [BorrowingController::class, 'index']);
    Route::post('/borrowings', [BorrowingController::class, 'store']);
    Route::get('/admin/dashboard', [BorrowingController::class, 'adminDashboard']);
    Route::patch('/borrowings/approve/{id}', [BorrowingController::class, 'approve']);
    Route::patch('/borrowings/reject/{id}', [BorrowingController::class, 'reject']);
    Route::patch('/borrowings/check-in/{id}', [BorrowingController::class, 'checkIn']);
    Route::patch('/borrowings/check-out/{id}', [BorrowingController::class, 'checkOut']);
    Route::delete('/borrowings/{id}', [BorrowingController::class, 'destroy']);
});
