<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\PersonalAccessToken;

// Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Google OAuth
Route::post('/auth/google/signup', [GoogleAuthController::class, 'signup'])->middleware('guest');
Route::post('/auth/google/login', [GoogleAuthController::class, 'login'])->middleware('guest');

// Auth bridge — handles redirect from old React app's OAuth/payment flow
Route::get('/auth/bridge/{token}', function (string $token) {
    if (auth()->check()) {
        return redirect('/');
    }

    $accessToken = PersonalAccessToken::findToken($token);
    if ($accessToken) {
        auth()->login($accessToken->tokenable);
        request()->session()->regenerate();
        return redirect('/');
    }

    return redirect()->route('login');
});

// Password reset
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request')->middleware('guest');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email')->middleware('guest');
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset')->middleware('guest');
Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store')->middleware('guest');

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
