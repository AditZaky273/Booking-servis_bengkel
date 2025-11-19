<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TechnicianController;

// Public Routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Customer Routes
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/services', [CustomerController::class, 'services'])->name('services');
    Route::get('/booking/{service}', [CustomerController::class, 'showBookingForm'])->name('booking.form');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/my-bookings', [CustomerController::class, 'myBookings'])->name('my-bookings');
    Route::get('/booking/{id}', [BookingController::class, 'show'])->name('booking.show');
    Route::get('/booking/{id}/edit', [BookingController::class, 'edit'])->name('booking.edit');
    Route::put('/booking/{id}', [BookingController::class, 'update'])->name('booking.update');
    Route::delete('/booking/{id}', [BookingController::class, 'destroy'])->name('booking.destroy');
    Route::get('/booking/{id}', [BookingController::class, 'show'])->name('booking.show');
    Route::get('/booking/{id}/edit', [BookingController::class, 'edit'])->name('booking.edit');
    Route::put('/booking/{id}', [BookingController::class, 'update'])->name('booking.update');
});

// Admin Routes (Admin & Owner bisa akses)
Route::middleware(['auth', 'role:admin,owner'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Booking Management
    Route::get('/bookings', [App\Http\Controllers\Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [App\Http\Controllers\Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::get('/bookings/{booking}/edit', [App\Http\Controllers\Admin\BookingController::class, 'edit'])->name('bookings.edit');
    Route::put('/bookings/{booking}', [App\Http\Controllers\Admin\BookingController::class, 'update'])->name('bookings.update');
    Route::delete('/bookings/{booking}', [App\Http\Controllers\Admin\BookingController::class, 'destroy'])->name('bookings.destroy');
    Route::post('/bookings/{booking}/assign-teknisi', [App\Http\Controllers\Admin\BookingController::class, 'assignTeknisi'])->name('bookings.assign');
    Route::patch('/bookings/{booking}/status', [App\Http\Controllers\Admin\BookingController::class, 'updateStatus'])->name('bookings.status');
    
    // Teknisi Management
    Route::resource('teknisi', App\Http\Controllers\Admin\TeknisiController::class);
    
    // Service Management
    Route::resource('services', App\Http\Controllers\Admin\ServiceController::class);
});

// Owner Routes (Hanya Owner yang bisa akses)
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    // Dashboard Owner
    Route::get('/dashboard', [App\Http\Controllers\OwnerController::class, 'dashboard'])->name('dashboard');
    
    // Laporan Pendapatan
    Route::get('/reports', [App\Http\Controllers\Owner\ReportController::class, 'index'])->name('reports.index');
    
    // Kelola User
    Route::get('/users', [App\Http\Controllers\Owner\UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [App\Http\Controllers\Owner\UserController::class, 'create'])->name('users.create');
    Route::post('/users', [App\Http\Controllers\Owner\UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [App\Http\Controllers\Owner\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [App\Http\Controllers\Owner\UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [App\Http\Controllers\Owner\UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/users/{id}/toggle-status', [App\Http\Controllers\Owner\UserController::class, 'toggleStatus'])->name('users.toggle-status');

    // Admin Area Routes (dengan prefix owner)
    // Booking Management
    Route::get('/bookings', [App\Http\Controllers\Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [App\Http\Controllers\Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::get('/bookings/{booking}/edit', [App\Http\Controllers\Admin\BookingController::class, 'edit'])->name('bookings.edit');
    Route::put('/bookings/{booking}', [App\Http\Controllers\Admin\BookingController::class, 'update'])->name('bookings.update');
    Route::delete('/bookings/{booking}', [App\Http\Controllers\Admin\BookingController::class, 'destroy'])->name('bookings.destroy');
    Route::post('/bookings/{booking}/assign-teknisi', [App\Http\Controllers\Admin\BookingController::class, 'assignTeknisi'])->name('bookings.assign');
    Route::patch('/bookings/{booking}/status', [App\Http\Controllers\Admin\BookingController::class, 'updateStatus'])->name('bookings.status');
    
    // Teknisi Management
    Route::resource('teknisi', App\Http\Controllers\Admin\TeknisiController::class);
    
    // Service Management
    Route::resource('services', App\Http\Controllers\Admin\ServiceController::class);
});