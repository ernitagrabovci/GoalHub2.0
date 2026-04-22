<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Redirect root
Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;
        return match($role) {
            'administrator' => redirect('/admin/dashboard'),
            'trainer', 'assistant_trainer' => redirect('/trainer/dashboard'),
            'player'        => redirect('/player/dashboard'),
            'parent'        => redirect('/parent/dashboard'),
            'financier'     => redirect('/finance/dashboard'),
            default         => redirect('/login'),
        };
    }
    return redirect()->route('login');
});

// Role-based route groups
Route::middleware(['auth'])->group(function () {
    Route::middleware('role:administrator')->prefix('admin')
         ->group(base_path('routes/admin.php'));

    Route::middleware('role:trainer')->prefix('trainer')
         ->group(base_path('routes/trainer.php'));

    Route::middleware('role:player')->prefix('player')
         ->group(base_path('routes/player.php'));

    Route::middleware('role:parent')->prefix('parent')
         ->group(base_path('routes/parent.php'));

    Route::middleware('role:financier')->prefix('finance')
         ->group(base_path('routes/finance.php'));
});
