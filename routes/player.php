<?php

use App\Http\Controllers\Player\CommunicationController;
use App\Http\Controllers\Player\DashboardController;
use App\Http\Controllers\Player\ProfileController;
use App\Http\Controllers\Player\SettingsController;
use App\Http\Controllers\Player\TacticalController;
use App\Http\Controllers\Player\TrainingMatchController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('player.dashboard');

/* ── Profile (read-only) ── */
Route::get('/profile', [ProfileController::class, 'show'])->name('player.profile');

/* ── Trainings ── */
Route::get('/trainings', [TrainingMatchController::class, 'trainings'])->name('player.trainings.index');
Route::get('/trainings/{training}', [TrainingMatchController::class, 'showTraining'])->name('player.trainings.show');
Route::post('/trainings/{training}/absence', [TrainingMatchController::class, 'reportAbsence'])->name('player.trainings.absence');
Route::post('/trainings/{training}/absence/cancel', [TrainingMatchController::class, 'cancelAbsence'])->name('player.trainings.absence.cancel');

/* ── Matches ── */
Route::get('/matches', [TrainingMatchController::class, 'matches'])->name('player.matches.index');
Route::get('/matches/{match}', [TrainingMatchController::class, 'showMatch'])->name('player.matches.show');

/* ── Academy (view shared only) ── */
Route::get('/academy', [TrainingMatchController::class, 'academy'])->name('player.academy.index');
Route::get('/academy/{material}', [TrainingMatchController::class, 'academyShow'])->name('player.academy.show');

/* ── Communication (trainer & admin only) ── */
Route::get('/notifications', [CommunicationController::class, 'notifications'])->name('player.communication.notifications');
Route::get('/messages', [CommunicationController::class, 'index'])->name('player.communication.index');
Route::get('/messages/{contact}', [CommunicationController::class, 'show'])->name('player.communication.show');
Route::post('/messages/{contact}', [CommunicationController::class, 'send'])->name('player.communication.send');
Route::get('/channel', [CommunicationController::class, 'channel'])->name('player.communication.channel');
Route::post('/channel', [CommunicationController::class, 'sendToChannel'])->name('player.communication.channel.send');

/* ── Groups ── */
Route::get('/groups', [CommunicationController::class, 'groups'])->name('player.groups.index');
Route::get('/groups/{group}', [CommunicationController::class, 'group'])->name('player.groups.show');
Route::post('/groups/{group}/message', [CommunicationController::class, 'sendToGroup'])->name('player.groups.message');

/* ── Tactical Board (shared scenes only) ── */
Route::get('/tactical', [TacticalController::class, 'index'])->name('player.tactical.index');
Route::get('/tactical/{tacticalScene}', [TacticalController::class, 'show'])->name('player.tactical.show');

/* ── Notifications ── */
Route::post('/notifications/read-all', [DashboardController::class, 'markNotificationsRead'])->name('player.notifications.read');

/* ── Settings ── */
Route::get('/settings', [SettingsController::class, 'index'])->name('player.settings');
Route::patch('/settings/password', [SettingsController::class, 'updatePassword'])->name('player.settings.password');
