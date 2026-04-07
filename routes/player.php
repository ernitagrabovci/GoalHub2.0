<?php

use App\Http\Controllers\Player\CommunicationController;
use App\Http\Controllers\Player\DashboardController;
use App\Http\Controllers\Player\ProfileController;
use App\Http\Controllers\Player\SettingsController;
use App\Http\Controllers\Player\TrainingMatchController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('player.dashboard');

/* ── Profile (read-only) ── */
Route::get('/profile', [ProfileController::class, 'show'])->name('player.profile');

/* ── Trainings ── */
Route::get('/trainings', [TrainingMatchController::class, 'trainings'])->name('player.trainings.index');
Route::get('/trainings/{training}', [TrainingMatchController::class, 'showTraining'])->name('player.trainings.show');
Route::post('/trainings/{training}/confirm', [TrainingMatchController::class, 'confirmAttendance'])->name('player.trainings.confirm');

/* ── Matches ── */
Route::get('/matches', [TrainingMatchController::class, 'matches'])->name('player.matches.index');
Route::get('/matches/{match}', [TrainingMatchController::class, 'showMatch'])->name('player.matches.show');

/* ── Academy (view shared only) ── */
Route::get('/academy', [TrainingMatchController::class, 'academy'])->name('player.academy.index');

/* ── Communication (trainer & admin only) ── */
Route::get('/messages', [CommunicationController::class, 'index'])->name('player.communication.index');
Route::get('/messages/{contact}', [CommunicationController::class, 'show'])->name('player.communication.show');
Route::post('/messages/{contact}', [CommunicationController::class, 'send'])->name('player.communication.send');
Route::get('/channel', [CommunicationController::class, 'channel'])->name('player.communication.channel');

/* ── Groups ── */
Route::get('/groups', [CommunicationController::class, 'groups'])->name('player.groups.index');
Route::get('/groups/{group}', [CommunicationController::class, 'group'])->name('player.groups.show');
Route::post('/groups/{group}/message', [CommunicationController::class, 'sendToGroup'])->name('player.groups.message');

/* ── Settings ── */
Route::get('/settings', [SettingsController::class, 'index'])->name('player.settings');
Route::patch('/settings/password', [SettingsController::class, 'updatePassword'])->name('player.settings.password');
