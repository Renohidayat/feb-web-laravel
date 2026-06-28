<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\SuperAdminMiddleware; // <--- TAMBAHKAN INI
/*
|--------------------------------------------------------------------------
| User Management Routes
|--------------------------------------------------------------------------
*/

Route::prefix('users')->name('users.')->group(function () {

    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/', [UserController::class, 'store'])->name('store');
    
    // --- PINDAHKAN INI KE ATAS ---
    // Route statis (kata pasti) harus dicek duluan sebelum wildcard (id)
    Route::delete('/bulk-delete', [UserController::class, 'bulkDelete'])
        ->name('bulk-delete')
        // Ganti string 'super_admin' dengan Class langsung
        ->middleware(SuperAdminMiddleware::class);
    // -----------------------------

    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
    
    // Route yang menangkap ID ({user}) simpan di paling bawah
    Route::match(['put', 'patch'], '/{user}', [UserController::class, 'update'])->name('update');
    Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');

    Route::post('/{user}/toggle-status', [UserController::class, 'toggleStatus'])
        ->name('toggle-status');
});