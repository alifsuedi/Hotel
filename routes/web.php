<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', [RoomController::class, 'index'])->name('home');

// Rooms
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');

// Booking (require auth for checkout)
Route::get('/rooms/{room}/book', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/rooms/{room}/book', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/my-bookings', [BookingController::class, 'myBookings'])->middleware('auth')->name('bookings.my');

// Simple auth
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('auth.register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Google OAuth
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
Route::get('/auth/google/callback/demo', [AuthController::class, 'handleGoogleCallbackDemo'])->name('google.callback.demo');

// Admin area (very small, no middleware added by default — add middleware in production)
Route::get('/admin/rooms', [AdminController::class, 'index'])->name('admin.rooms.index');
Route::get('/admin/rooms/create', [AdminController::class, 'create'])->name('admin.rooms.create');
Route::post('/admin/rooms', [AdminController::class, 'store'])->name('admin.rooms.store');
Route::get('/admin/rooms/{room}/edit', [AdminController::class, 'edit'])->name('admin.rooms.edit');
Route::put('/admin/rooms/{room}', [AdminController::class, 'update'])->name('admin.rooms.update');
Route::delete('/admin/rooms/{room}', [AdminController::class, 'destroy'])->name('admin.rooms.destroy');

