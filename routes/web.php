<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use Illuminate\Support\Facades\Route;

// =============================================
// Route Publik (Tanpa Login)
// =============================================
Route::get('/', function () {
    return view('welcome');
});

// =============================================
// Route Dashboard
// Permission yang dibutuhkan: view-dashboard
// =============================================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'permission:view-dashboard'])
  ->name('dashboard');

// =============================================
// Route Admin (Hanya Role Admin)
// =============================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ---------------------------------------------
        // User Management
        // ---------------------------------------------

        // Daftar User
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        // Form Edit User
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        // Update User
        Route::put('/users/{user}', [UserController::class, 'update'])
            ->name('users.update');

        // Hapus User
        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        // ---------------------------------------------
        // Role Management
        // ---------------------------------------------

        // Daftar Role
        Route::get('/roles', [RoleController::class, 'index'])
            ->name('roles.index');

        // Form Tambah Role
        Route::get('/roles/create', [RoleController::class, 'create'])
            ->name('roles.create');

        // Simpan Role Baru
        Route::post('/roles', [RoleController::class, 'store'])
            ->name('roles.store');

        // Form Edit Role
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
            ->name('roles.edit');

        // Update Role
        Route::put('/roles/{role}', [RoleController::class, 'update'])
            ->name('roles.update');

        // Hapus Role
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
            ->name('roles.destroy');
    });

// =============================================
// Route Profile (Laravel Breeze)
// =============================================
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';