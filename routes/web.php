
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AuthController;

// REGISTER
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// ROUTE YANG MEMBUTUHKAN LOGIN
Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout']);

    // ADMIN DAN STAFF BISA MELIHAT DATA
    Route::get('/', [StaffController::class, 'index']);

    // KHUSUS ADMIN
    Route::middleware('admin')->group(function () {

        // TAMBAH DATA
        Route::get('/create', [StaffController::class, 'create']);
        Route::post('/store', [StaffController::class, 'store']);

        // EDIT DATA
        Route::get('/edit/{id}', [StaffController::class, 'edit']);
        Route::put('/update/{id}', [StaffController::class, 'update']);

        // HAPUS DATA
        Route::delete('/hapus/{id}', [StaffController::class, 'destroy']);

    });

});
