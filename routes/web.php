<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// DataTables AJAX (auth)
Route::get('users/data', [UserController::class, 'data'])->name('users.data')->middleware('auth');
Route::get('roles/data', [RoleController::class, 'data'])->name('roles.data')->middleware('auth');

// Backoffice (auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');

    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    Route::get('roles/get-permissions/{role}', [RoleController::class, 'getPermissions'])->name('roles.get-permissions');
});
