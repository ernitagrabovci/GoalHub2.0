<?php

use App\Http\Controllers\Finance\CommunicationController;
use App\Http\Controllers\Finance\DashboardController;
use App\Http\Controllers\Finance\FeeController;
use App\Http\Controllers\Finance\ReportController;
use App\Http\Controllers\Finance\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('finance.dashboard');

/* ── Fees ── */
Route::get('/fees',                  [FeeController::class, 'index'])->name('finance.fees.index');
Route::get('/fees/{fee}',            [FeeController::class, 'show'])->name('finance.fees.show');
Route::post('/fees/{fee}/payment',   [FeeController::class, 'registerPayment'])->name('finance.fees.payment');

/* ── Reports ── */
Route::get('/reports', [ReportController::class, 'index'])->name('finance.reports.index');

/* ── Communication ── */
Route::get('/communication/notifications', [CommunicationController::class, 'notifications'])->name('finance.communication.notifications');
Route::get('/communication/messages',      [CommunicationController::class, 'messages'])->name('finance.communication.messages');
Route::get('/communication/messages/{user}', [CommunicationController::class, 'conversation'])->name('finance.communication.conversation');
Route::post('/communication/messages',     [CommunicationController::class, 'sendMessage'])->name('finance.communication.message');

/* ── Settings ── */
Route::get('/settings',            [SettingsController::class, 'index'])->name('finance.settings');
Route::patch('/settings/password', [SettingsController::class, 'updatePassword'])->name('finance.settings.password');
