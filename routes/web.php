<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [ReportController::class, 'dashboard']);
    Route::get('/faktur', [InvoiceController::class, 'index']);
    Route::get('/faktur/baru', [InvoiceController::class, 'create']);
    Route::post('/faktur', [InvoiceController::class, 'store']);
    Route::get('/faktur/{invoice}', [InvoiceController::class, 'show'])->name('faktur.show');
    Route::post('/faktur/{invoice}/bayar', [InvoiceController::class, 'pay']);
    Route::get('/laporan', [ReportController::class, 'index']);
    Route::middleware(AdminOnly::class)->group(function () {
        Route::get('/stok', [ReportController::class, 'stock']);
        Route::get('/master/{type}', [MasterController::class, 'index']);
        Route::post('/master/{type}/{id?}', [MasterController::class, 'save'])->whereNumber('id');
        Route::delete('/master/{type}/{id}', [MasterController::class, 'destroy'])->whereNumber('id');
    });
});
