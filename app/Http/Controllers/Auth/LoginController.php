<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Llogaria juaj është çaktivizuar.']);
            }

            $user->update(['last_login_at' => now()]);

            return redirect()->intended($this->redirectPath($user->role));
        }

        return back()->withErrors(['email' => 'Email-i ose fjalëkalimi është i pasaktë.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function redirectPath(string $role): string
    {
        return match($role) {
            'administrator'    => '/admin/dashboard',
            'trainer'          => '/trainer/dashboard',
            'assistant_trainer' => '/trainer/dashboard',
            'technical_staff'   => '/trainer/dashboard',
            'player'           => '/player/dashboard',
            'parent'           => '/parent/dashboard',
            'financier'        => '/finance/dashboard',
            default            => '/',
        };
    }
}
