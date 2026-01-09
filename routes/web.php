<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\FacultyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Shared middleware for authenticated users
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('password', [App\Http\Controllers\PasswordController::class, 'update'])->name('password.update');
});

// Student Routes
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'student'])->name('dashboard');
    Route::resource('resources', ResourceController::class);
});

// Faculty Routes
Route::middleware(['auth', 'role:faculty'])->prefix('faculty')->name('faculty.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'faculty'])->name('dashboard');
    Route::get('/resources/rejected', [FacultyController::class, 'rejected'])->name('resources.rejected');
    Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');
    Route::get('/resources/{resource}', [ResourceController::class, 'show'])->name('resources.show');
    Route::patch('/resources/{resource}/approve', [FacultyController::class, 'approve'])->name('resources.approve');
    Route::patch('/resources/{resource}/reject', [FacultyController::class, 'reject'])->name('resources.reject');
    Route::patch('/users/{user}/block', [FacultyController::class, 'block'])->name('users.block');
});

require __DIR__ . '/auth.php';
