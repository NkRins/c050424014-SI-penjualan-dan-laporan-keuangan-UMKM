<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::redirect('/', '/dashboard');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

// POS
Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
Route::post('/pos/process', [POSController::class, 'processTransaction'])->name('pos.process');

// Inventory
Route::resource('inventory', InventoryController::class);

// Customers
Route::resource('customers', CustomerController::class);

// Finance
Route::get('/finance', [FinanceController::class, 'index'])->name('finance.index');
Route::get('/finance/{laporan}', [FinanceController::class, 'show'])->name('finance.show');
Route::get('/finance/{laporan}/print', [FinanceController::class, 'printReport'])->name('finance.print');

// Logs
Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
