<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FineSettingController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Books
Route::resource('books', BookController::class);

// Borrowings/Transactions
Route::resource('borrowings', BorrowingController::class);
Route::get('/borrowings/request/{book?}', [BorrowingController::class, 'request'])->name('borrowings.request')->middleware('auth');
Route::post('/borrowings/request', [BorrowingController::class, 'storeRequest'])->name('borrowings.storeRequest')->middleware('auth');
Route::post('/borrowings/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('borrowings.approve')->middleware('auth');
Route::post('/borrowings/{borrowing}/reject', [BorrowingController::class, 'reject'])->name('borrowings.reject')->middleware('auth');
Route::post('/borrowings/{borrowing}/pickup', [BorrowingController::class, 'pickup'])->name('borrowings.pickup')->middleware('auth');
Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'return'])->name('borrowings.return')->middleware('auth');
Route::post('/books/{book}/borrow', [BorrowingController::class, 'borrow'])->name('books.borrow')->middleware('auth');

// Categories (Admin only)
Route::resource('categories', CategoryController::class);

// Users/Members (Admin only)
Route::resource('users', UserController::class);

// Fine Settings (Admin only)
Route::get('/fine-settings', [FineSettingController::class, 'show'])->name('fine-settings.show')->middleware('auth');
Route::put('/fine-settings', [FineSettingController::class, 'update'])->name('fine-settings.update')->middleware('auth');
