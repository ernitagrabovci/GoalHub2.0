<?php

use App\Http\Controllers\Trainer\AcademyController;
use App\Http\Controllers\Trainer\AiController;
use App\Http\Controllers\Trainer\TacticalController;
use App\Http\Controllers\Trainer\CommunicationController;
use App\Http\Controllers\Trainer\DashboardController;
use App\Http\Controllers\Trainer\GroupController;
use App\Http\Controllers\Trainer\MatchController;
use App\Http\Controllers\Trainer\MedicalController;
use App\Http\Controllers\Trainer\SettingsController;
use App\Http\Controllers\Trainer\TeamController;
use App\Http\Controllers\Trainer\TrainingController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('trainer.dashboard');

// AI
Route::post('/ai/test', [AiController::class, 'test'])->name('trainer.ai.test');

// Trainings
Route::get('trainings/field-availability', [TrainingController::class, 'fieldAvailability'])->name('trainer.trainings.field-availability');
Route::resource('trainings', TrainingController::class)->names('trainer.trainings');
Route::get('trainings/{training}/attendance', [TrainingController::class, 'attendance'])->name('trainer.trainings.attendance');
Route::post('trainings/{training}/attendance', [TrainingController::class, 'saveAttendance'])->name('trainer.trainings.attendance.save');
Route::put('trainings/{training}/attendance', [TrainingController::class, 'updateAttendance'])->name('trainer.trainings.attendance.update');

// Matches (read + stats only — CRUD is handled by Admin)
Route::get('matches',              [MatchController::class, 'index'])->name('trainer.matches.index');
Route::get('matches/{match}',      [MatchController::class, 'show'])->name('trainer.matches.show');
Route::get('matches/{match}/stats',   [MatchController::class, 'stats'])->name('trainer.matches.stats');
Route::post('matches/{match}/stats',  [MatchController::class, 'saveStats'])->name('trainer.matches.stats.save');
Route::get('matches/{match}/lineup',      [MatchController::class, 'lineup'])->name('trainer.matches.lineup');
Route::post('matches/{match}/lineup',     [MatchController::class, 'saveLineup'])->name('trainer.matches.lineup.save');
Route::get('matches/{match}/lineup-json', [MatchController::class, 'lineupJson'])->name('trainer.matches.lineup.json');

// Medical
Route::get('medical', [MedicalController::class, 'index'])->name('trainer.medical.index');
Route::get('medical/create', [MedicalController::class, 'create'])->name('trainer.medical.create');
Route::post('medical', [MedicalController::class, 'store'])->name('trainer.medical.store');
Route::get('medical/{injury}', [MedicalController::class, 'show'])->name('trainer.medical.show');
Route::get('medical/{injury}/edit', [MedicalController::class, 'edit'])->name('trainer.medical.edit');
Route::put('medical/{injury}', [MedicalController::class, 'update'])->name('trainer.medical.update');
Route::get('medical/{injury}/recover',   [MedicalController::class, 'showRecover'])->name('trainer.medical.recover.form');
Route::patch('medical/{injury}/recover', [MedicalController::class, 'markRecovered'])->name('trainer.medical.recover');

// Team & Ratings
Route::get('team', [TeamController::class, 'index'])->name('trainer.team.index');
Route::get('team/attendance',                          [TeamController::class, 'attendance'])->name('trainer.team.attendance');
Route::post('team/attendance',                         [TeamController::class, 'saveTeamAttendance'])->name('trainer.team.attendance.save');
Route::get('team/attendance/history',                  [TeamController::class, 'attendanceHistory'])->name('trainer.team.attendance.history');
Route::get('team/attendance/history/{training}',       [TeamController::class, 'attendanceHistoryShow'])->name('trainer.team.attendance.history.show');
Route::post('team/attendance/history/{training}',      [TeamController::class, 'updateAttendanceHistory'])->name('trainer.team.attendance.history.update');
Route::get('team/ratings', [TeamController::class, 'ratings'])->name('trainer.team.ratings');
Route::get('team/{player}', [TeamController::class, 'show'])->name('trainer.team.show');
Route::get('team/{player}/rate', [TeamController::class, 'rate'])->name('trainer.team.rate');
Route::post('team/{player}/rate', [TeamController::class, 'storeRating'])->name('trainer.team.rate.store');

// Academy
Route::get('academy/videos', [AcademyController::class, 'videos'])->name('trainer.academy.videos');
Route::get('academy/sessions', [AcademyController::class, 'sessions'])->name('trainer.academy.sessions');
Route::resource('academy', AcademyController::class)->names('trainer.academy');

// Communication
Route::get('communication', [CommunicationController::class, 'index'])->name('trainer.communication.index');
Route::post('communication/messages', [CommunicationController::class, 'sendMessage'])->name('trainer.communication.message');
Route::get('communication/channel', [CommunicationController::class, 'channel'])->name('trainer.communication.channel');
Route::post('communication/channel', [CommunicationController::class, 'sendToChannel'])->name('trainer.communication.channel.send');
Route::get('communication/notifications', [CommunicationController::class, 'notifications'])->name('trainer.communication.notifications');
Route::get('communication/{user}', [CommunicationController::class, 'conversation'])->name('trainer.communication.conversation');

// Tactical Board
Route::get('tactical',                           [TacticalController::class, 'index'])->name('trainer.tactical.index');
Route::get('tactical/create',                    [TacticalController::class, 'create'])->name('trainer.tactical.create');
Route::get('tactical/team-data',                 [TacticalController::class, 'teamData'])->name('trainer.tactical.team-data');
Route::post('tactical',                          [TacticalController::class, 'store'])->name('trainer.tactical.store');
Route::post('tactical/save-as-template',          [TacticalController::class, 'saveAsTemplate'])->name('trainer.tactical.save-template');
Route::post('tactical/ai-suggest',               [TacticalController::class, 'aiSuggest'])->name('trainer.tactical.ai-suggest');
Route::post('tactical/vulnerability-scan',             [TacticalController::class, 'vulnerabilityScan'])->name('trainer.tactical.vulnerability-scan');
Route::post('tactical/vulnerability-fix',              [TacticalController::class, 'fixFromVulnerability'])->name('trainer.tactical.vulnerability-fix');
Route::post('tactical/{tacticalScene}/vulnerability-save',  [TacticalController::class, 'saveVulnerabilityScan'])->name('trainer.tactical.vulnerability-save');
Route::delete('tactical/{tacticalScene}/vulnerability-scan', [TacticalController::class, 'clearVulnerabilityScan'])->name('trainer.tactical.vulnerability-clear');
Route::post('tactical/{tacticalScene}/analyze',    [TacticalController::class, 'analyzeScene'])->name('trainer.tactical.analyze');
Route::delete('tactical/{tacticalScene}/analysis', [TacticalController::class, 'clearAnalysis'])->name('trainer.tactical.clear-analysis');
Route::get('tactical/{tacticalScene}',           [TacticalController::class, 'show'])->name('trainer.tactical.show');
Route::get('tactical/{tacticalScene}/edit',      [TacticalController::class, 'edit'])->name('trainer.tactical.edit');
Route::get('tactical/{tacticalScene}/data',       [TacticalController::class, 'dataJson'])->name('trainer.tactical.data');
Route::put('tactical/{tacticalScene}',           [TacticalController::class, 'update'])->name('trainer.tactical.update');
Route::patch('tactical/{tacticalScene}/share',   [TacticalController::class, 'toggleShare'])->name('trainer.tactical.share');
Route::delete('tactical/{tacticalScene}',        [TacticalController::class, 'destroy'])->name('trainer.tactical.destroy');
Route::delete('tactical/{tacticalScene}/template', [TacticalController::class, 'deleteTemplate'])->name('trainer.tactical.delete-template');

// Drills (Stërvitjet)
Route::post('drills/ai-generate', [\App\Http\Controllers\Trainer\DrillController::class, 'aiGenerate'])->name('trainer.drills.ai-generate');
Route::resource('drills', \App\Http\Controllers\Trainer\DrillController::class)
    ->except(['edit'])
    ->names('trainer.drills');

// Groups
Route::get('groups', [GroupController::class, 'index'])->name('trainer.groups.index');
Route::post('groups', [GroupController::class, 'store'])->name('trainer.groups.store');
Route::get('groups/{group}', [GroupController::class, 'show'])->name('trainer.groups.show');
Route::post('groups/{group}/message', [GroupController::class, 'sendMessage'])->name('trainer.groups.message');
Route::delete('groups/{group}', [GroupController::class, 'destroy'])->name('trainer.groups.destroy');

// Settings
Route::get('settings', [SettingsController::class, 'index'])->name('trainer.settings.index');
Route::put('settings', [SettingsController::class, 'update'])->name('trainer.settings.update');
