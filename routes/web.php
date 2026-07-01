<?php

use App\Http\Controllers\Auth\LocaleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Password reset
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request')->middleware('guest');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email')->middleware('guest');
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset')->middleware('guest');
Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store')->middleware('guest');

// Registration
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register')->middleware('guest');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store')->middleware('guest');

// Payment
Route::get('/payment', [RegisteredUserController::class, 'payment'])->name('payment')->middleware('auth');
Route::post('/payment/confirm', [RegisteredUserController::class, 'confirmPayment'])->name('payment.confirm')->middleware('auth');

// Bridge — accepts an API token from the React frontend and creates a session
Route::get('/auth/bridge/{token}', function (string $token) {
    $hash = hash('sha256', $token);
    $user = \App\Models\User::where('api_token', $hash)->first();

    if (!$user) {
        return redirect()->route('login')->withErrors(['email' => __('Lidhja e sesionit dështoi. Ju lutemi kyçuni përsëri.')]);
    }

    if (!$user->is_active) {
        return redirect()->route('login')->withErrors(['email' => __('Llogaria nuk është aktive.')]);
    }

    auth()->login($user);
    $user->update(['last_login_at' => now()]);

    $role = $user->role;
    $path = match($role) {
        'administrator' => '/admin/dashboard',
        'trainer', 'assistant_trainer', 'technical_staff' => '/trainer/dashboard',
        'player'        => '/player/dashboard',
        'parent'        => '/parent/dashboard',
        'financier'     => '/finance/dashboard',
        default         => '/',
    };

    return redirect($path);
})->name('auth.bridge');

// Language switch
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('lang.switch');

// Root — show GoalHub landing page
Route::get('/', function () {
    return view('welcome');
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
