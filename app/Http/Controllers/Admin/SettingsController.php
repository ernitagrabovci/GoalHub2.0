<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.settings.llogaria');
    }

    public function llogaria()
    {
        return view('admin.settings.llogaria', [
            'user' => Auth::user(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'language' => 'required|in:sq,en',
        ]);

        Auth::user()->update([
            'name'     => $request->name,
            'language' => $request->language,
        ]);

        return back()->with('success', 'Profili u ruajt me sukses!');
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|unique:users,email,' . Auth::id(),
            'password' => 'required',
        ]);

        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->withErrors(['password' => 'Fjalëkalimi aktual është i gabuar.'])->withInput();
        }

        Auth::user()->update(['email' => $request->email]);

        return back()->with('success', 'Email adresa u ndryshua me sukses!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Fjalëkalimi aktual është i gabuar.']);
        }

        Auth::user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Fjalëkalimi u ndryshua me sukses!');
    }

    public function klubi()
    {
        $club = Club::first();
        return view('admin.settings.klubi', compact('club'));
    }

    public function updateClub(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'nullable|email|max:255',
            'phone'          => 'nullable|string|max:50',
            'address'        => 'nullable|string|max:255',
            'founded_year'   => 'nullable|integer|min:1800|max:' . date('Y'),
            'fee_due_day'    => 'nullable|integer|min:1|max:28',
            'fee_grace_days' => 'nullable|integer|min:0|max:90',
        ]);

        $club = Club::first();
        if ($club) {
            $club->update($request->only('name', 'email', 'phone', 'address', 'founded_year', 'fee_due_day', 'fee_grace_days'));
        }

        return back()->with('success', 'Cilësimet e klubit u ruajtën me sukses!');
    }

    public function sezoni()
    {
        $club    = Club::with(['seasons' => fn($q) => $q->orderByDesc('start_date')])->first();
        $seasons = $club?->seasons ?? collect();
        $active  = $seasons->where('is_active', true)->first();

        return view('admin.settings.sezoni', compact('club', 'seasons', 'active'));
    }

    public function njoftimet()
    {
        return view('admin.settings.njoftimet', [
            'user' => Auth::user(),
        ]);
    }

    public function siguria()
    {
        $loginHistory = Auth::user()
            ->notifications()
            ->whereIn('type', ['login_success', 'login_failed'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('admin.settings.siguria', [
            'user'         => Auth::user(),
            'loginHistory' => $loginHistory,
        ]);
    }
}
