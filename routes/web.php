<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| USER (Public)
|--------------------------------------------------------------------------
*/

Route::get('/', [UserController::class, 'index'])->name('user.home');

// Halaman tabel data penerima (Rekapitulasi)
Route::get('/data-penerima', [UserController::class, 'dataPenerima'])->name('user.data');

// Route BARU untuk detail penerima (sesuai kebutuhan Anda)
Route::get('/user/detail-penerima', [UserController::class, 'showDetailPenerima'])->name('user.detail.penerima');

// FILTER & SEARCH DIARAHKAN KE dataPenerima untuk mendapatkan tampilan rekap
Route::get('/data-penerima/search', [UserController::class, 'dataPenerima'])->name('user.search');

// Export PDF total penerima
Route::get('/data-penerima/export', [UserController::class, 'exportPdf'])->name('user.export');


/*
|--------------------------------------------------------------------------
| ADMIN LOGIN (tanpa prefix)
|--------------------------------------------------------------------------
*/

// Halaman login admin
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])
    ->name('admin.login'); 

// Proses login admin
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

// Logout admin
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');


/*
|--------------------------------------------------------------------------
| ADMIN PANEL (Dengan Middleware Auth)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('auth:admin')->group(function () {

    // Dashboard admin
    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | CRUD PENERIMA
    |--------------------------------------------------------------------------
    */

    // List
    Route::get('/penerima', [AdminController::class, 'list'])
        ->name('admin.penerima.list');

    // Create
    Route::get('/penerima/create', [AdminController::class, 'create'])
        ->name('admin.penerima.create');

    Route::post('/penerima/store', [AdminController::class, 'store'])
        ->name('admin.penerima.store');

    // Edit
    Route::get('/penerima/edit/{id}', [AdminController::class, 'edit'])
        ->name('admin.penerima.edit');

    Route::put('/penerima/update/{id}', [AdminController::class, 'update'])
        ->name('admin.penerima.update');

    // Delete
    Route::delete('/penerima/delete/{id}', [AdminController::class, 'delete'])
        ->name('admin.penerima.delete');

    // Search
    Route::get('/penerima/search', [AdminController::class, 'search'])
        ->name('admin.penerima.search');

    // Filter
    Route::get('/penerima/filter', [AdminController::class, 'filter'])
        ->name('admin.penerima.filter');

    /*
    |--------------------------------------------------------------------------
    | EXPORT PDF
    |--------------------------------------------------------------------------
    */

    Route::get('/export/mingguan', [AdminController::class, 'exportWeekly'])
        ->name('admin.export.weekly');

    Route::get('/export/bulanan', [AdminController::class, 'exportMonthly'])
        ->name('admin.export.monthly');

});