<?php

use App\Http\Controllers\Admin\ConferenceController as AdminConferenceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ClientConferenceController;
use App\Http\Controllers\EmployeeConferenceController;
use App\Http\Controllers\HomeController;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('client')->name('client.')->group(function () {
    Route::get('/conferences', [ClientConferenceController::class, 'index'])->name('conferences.index');
    Route::get('/conferences/{conference}', [ClientConferenceController::class, 'show'])->name('conferences.show');
    Route::post('/conferences/{conference}/register', [ClientConferenceController::class, 'register'])
        ->middleware(['auth', 'role:'.Role::CLIENT])
        ->name('conferences.register');
});

Route::prefix('employee')->middleware(['auth', 'role:'.Role::EMPLOYEE.','.Role::ADMIN])->name('employee.')->group(function () {
    Route::get('/conferences', [EmployeeConferenceController::class, 'index'])->name('conferences.index');
    Route::get('/conferences/{conference}', [EmployeeConferenceController::class, 'show'])->name('conferences.show');
});

Route::prefix('admin')->middleware(['auth', 'role:'.Role::ADMIN])->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::get('/conferences', [AdminConferenceController::class, 'index'])->name('conferences.index');
    Route::get('/conferences/create', [AdminConferenceController::class, 'create'])->name('conferences.create');
    Route::post('/conferences', [AdminConferenceController::class, 'store'])->name('conferences.store');
    Route::get('/conferences/{conference}/edit', [AdminConferenceController::class, 'edit'])->name('conferences.edit');
    Route::put('/conferences/{conference}', [AdminConferenceController::class, 'update'])->name('conferences.update');
    Route::delete('/conferences/{conference}', [AdminConferenceController::class, 'destroy'])->name('conferences.destroy');
});
