<?php

use App\Http\Controllers\Guardian\ChildController;
use App\Http\Controllers\Guardian\CommunicationController;
use App\Http\Controllers\Guardian\DashboardController;
use App\Http\Controllers\Guardian\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('parent.dashboard');

/* ── Child ── */
Route::get('/child/{player}',             [ChildController::class, 'show'])->name('parent.child.show');
Route::get('/child/{player}/attendance',  [ChildController::class, 'attendance'])->name('parent.child.attendance');
Route::get('/child/{player}/ratings',     [ChildController::class, 'ratings'])->name('parent.child.ratings');
Route::get('/child/{player}/fees',        [ChildController::class, 'fees'])->name('parent.child.fees');
Route::get('/child/{player}/trainings',   [ChildController::class, 'trainings'])->name('parent.child.trainings');
Route::get('/child/{player}/matches',     [ChildController::class, 'matches'])->name('parent.child.matches');

/* ── Communication ── */
Route::get('/messages',                [CommunicationController::class, 'index'])->name('parent.communication.index');
Route::get('/messages/{contact}',      [CommunicationController::class, 'show'])->name('parent.communication.show');
Route::post('/messages/{contact}',     [CommunicationController::class, 'send'])->name('parent.communication.send');
Route::get('/notifications',           [CommunicationController::class, 'notifications'])->name('parent.communication.notifications');

/* ── Settings ── */
Route::get('/settings',            [SettingsController::class, 'index'])->name('parent.settings');
Route::patch('/settings/password', [SettingsController::class, 'updatePassword'])->name('parent.settings.password');
