<?php

use App\Http\Controllers\Finance\DashboardController;
use App\Http\Controllers\Finance\FeeController;
use App\Http\Controllers\Finance\ReportController;
use App\Http\Controllers\Finance\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('finance.dashboard');

/* ── Fees ── */
Route::get('/fees',                  [FeeController::class, 'index'])->name('finance.fees.index');
Route::get('/fees/create',           [FeeController::class, 'create'])->name('finance.fees.create');
Route::post('/fees',                 [FeeController::class, 'store'])->name('finance.fees.store');
Route::get('/fees/{fee}',            [FeeController::class, 'show'])->name('finance.fees.show');
Route::post('/fees/{fee}/payment',   [FeeController::class, 'registerPayment'])->name('finance.fees.payment');

/* ── Reports ── */
Route::get('/reports', [ReportController::class, 'index'])->name('finance.reports.index');

/* ── Settings ── */
Route::get('/settings',            [SettingsController::class, 'index'])->name('finance.settings');
Route::patch('/settings/password', [SettingsController::class, 'updatePassword'])->name('finance.settings.password');
