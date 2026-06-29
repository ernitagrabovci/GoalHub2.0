<?php

use App\Http\Controllers\Admin\ClubController;
use App\Http\Controllers\Admin\CompetitionController;
use App\Http\Controllers\Admin\CommunicationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\MatchController;
use App\Http\Controllers\Admin\MedicalController;
use App\Http\Controllers\Admin\PlayerController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

// Players
Route::get('players/medical',          [PlayerController::class, 'medical'])->name('admin.players.medical');
Route::get('players/statistics',       [PlayerController::class, 'statistics'])->name('admin.players.statistics');
Route::get('players/ratings',          [PlayerController::class, 'ratings'])->name('admin.players.ratings');
Route::post('players/{player}/injury', [PlayerController::class, 'storeInjury'])->name('admin.players.storeInjury');
Route::post('players/positions',                 [PlayerController::class, 'storePosition'])->name('admin.players.positions.store');
Route::put('players/positions/{position}',        [PlayerController::class, 'updatePosition'])->name('admin.players.positions.update');
Route::delete('players/positions/{position}',     [PlayerController::class, 'destroyPosition'])->name('admin.players.positions.destroy');
Route::post('players/{player}/rating', [PlayerController::class, 'storeRating'])->name('admin.players.storeRating');
Route::resource('players', PlayerController::class)->names('admin.players');
Route::patch('players/{player}/health',        [PlayerController::class, 'updateHealth'])->name('admin.players.health');

// Teams
Route::get('teams/transfers',  [TeamController::class, 'transfers'])->name('admin.teams.transfers');
Route::post('teams/transfers', [TeamController::class, 'doTransfer'])->name('admin.teams.doTransfer');
Route::get('teams/statistics', [TeamController::class, 'statistics'])->name('admin.teams.statistics');
Route::resource('teams', TeamController::class)->names('admin.teams');

// Users
Route::get('users/roles',    [UserController::class, 'roles'])->name('admin.users.roles');
Route::patch('users/{user}/change-role', [UserController::class, 'changeRole'])->name('admin.users.changeRole');
Route::get('users/activity', [UserController::class, 'activity'])->name('admin.users.activity');
Route::resource('users', UserController::class)->names('admin.users');
Route::patch('users/{user}/toggle', [UserController::class, 'toggle'])->name('admin.users.toggle');

// Pagesat
Route::get('finance',                             [FinanceController::class, 'index'])->name('admin.finance.index');
Route::get('finance/fees',                        [FinanceController::class, 'fees'])->name('admin.finance.fees');
Route::post('finance/fees',                       [FinanceController::class, 'store'])->name('admin.finance.store');
Route::get('finance/reports',                     [FinanceController::class, 'reports'])->name('admin.finance.reports');
Route::get('finance/player/{player}/unpaid',      [FinanceController::class, 'playerUnpaidMonths'])->name('admin.finance.player.unpaid');
Route::get('finance/{fee}',                       [FinanceController::class, 'show'])->name('admin.finance.show');
Route::patch('finance/{fee}/pay',                 [FinanceController::class, 'registerPayment'])->name('admin.finance.pay');

// Matches
Route::resource('matches', MatchController::class)->names('admin.matches');

// Medical
Route::get('medical',         [MedicalController::class, 'index'])->name('admin.medical.index');
Route::get('medical/{injury}', [MedicalController::class, 'show'])->name('admin.medical.show');

// Communication
Route::get('communication',                   [CommunicationController::class, 'index'])->name('admin.communication.index');
Route::post('communication/notifications',    [CommunicationController::class, 'sendNotification'])->name('admin.communication.notify');
Route::get('communication/messages',          [CommunicationController::class, 'messages'])->name('admin.communication.messages');
Route::post('communication/messages',         [CommunicationController::class, 'sendMessage'])->name('admin.communication.message');
Route::get('communication/channels',          [CommunicationController::class, 'channels'])->name('admin.communication.channels');
Route::post('communication/channels/{team}',  [CommunicationController::class, 'sendToChannel'])->name('admin.communication.channel.send');
Route::get('communication/emails',            [CommunicationController::class, 'emails'])->name('admin.communication.emails');
Route::post('communication/groups',           [CommunicationController::class, 'createGroup'])->name('admin.communication.group.create');
Route::post('communication/groups/{group}',   [CommunicationController::class, 'sendGroupMessage'])->name('admin.communication.group.send');
Route::post('communication/mark-all-read',   [CommunicationController::class, 'markAllRead'])->name('admin.communication.mark.read');

// Reports
Route::get('reports',          [ReportController::class, 'index'])->name('admin.reports.index');
Route::get('reports/matches',  [ReportController::class, 'matches'])->name('admin.reports.matches');
Route::get('reports/finance',  [ReportController::class, 'finance'])->name('admin.reports.finance');
Route::get('reports/activity', [ReportController::class, 'activity'])->name('admin.reports.activity');

// Club
Route::get('club',         fn() => redirect()->route('admin.club.profili'))->name('admin.club.edit');
Route::get('club/profili', [ClubController::class, 'profili'])->name('admin.club.profili');
Route::get('club/sezoni',  [ClubController::class, 'sezoni'])->name('admin.club.sezoni');
Route::get('club/fushat',  [ClubController::class, 'fushat'])->name('admin.club.fushat');
Route::put('club',         [ClubController::class, 'update'])->name('admin.club.update');
// Seasons
Route::post('club/seasons', [ClubController::class, 'storeSeason'])->name('admin.club.seasons.store');
Route::patch('club/seasons/{season}/activate', [ClubController::class, 'activateSeason'])->name('admin.club.seasons.activate');
Route::delete('club/seasons/{season}', [ClubController::class, 'destroySeason'])->name('admin.club.seasons.destroy');
// Training Fields
Route::post('club/fields', [ClubController::class, 'storeField'])->name('admin.club.fields.store');
Route::put('club/fields/{field}', [ClubController::class, 'updateField'])->name('admin.club.fields.update');
Route::delete('club/fields/{field}', [ClubController::class, 'destroyField'])->name('admin.club.fields.destroy');

// Competitions
Route::get('competitions', [CompetitionController::class, 'index'])->name('admin.competitions.index');
Route::post('competitions', [CompetitionController::class, 'store'])->name('admin.competitions.store');
Route::patch('competitions/{competition}/toggle', [CompetitionController::class, 'toggle'])->name('admin.competitions.toggle');
Route::delete('competitions/{competition}', [CompetitionController::class, 'destroy'])->name('admin.competitions.destroy');

// Settings
Route::get('settings',               [SettingsController::class, 'index'])->name('admin.settings.index');
Route::get('settings/llogaria',      [SettingsController::class, 'llogaria'])->name('admin.settings.llogaria');
Route::put('settings/profile',       [SettingsController::class, 'updateProfile'])->name('admin.settings.profile.update');
Route::put('settings/email',         [SettingsController::class, 'updateEmail'])->name('admin.settings.email.update');
Route::put('settings/password',      [SettingsController::class, 'updatePassword'])->name('admin.settings.password.update');
Route::get('settings/klubi',         [SettingsController::class, 'klubi'])->name('admin.settings.klubi');
Route::put('settings/klubi',         [SettingsController::class, 'updateClub'])->name('admin.settings.klubi.update');
Route::get('settings/sezoni',        [SettingsController::class, 'sezoni'])->name('admin.settings.sezoni');
Route::get('settings/njoftimet',     [SettingsController::class, 'njoftimet'])->name('admin.settings.njoftimet');
Route::get('settings/siguria',       [SettingsController::class, 'siguria'])->name('admin.settings.siguria');
