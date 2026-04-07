<?php

namespace App\Http\Controllers\Guardian;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guardian\UpdatePasswordRequest;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function index()
    {
        return view('parent.settings.index');
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        auth()->user()->update([
            'password' => Hash::make($request->validated('new_password')),
        ]);

        return back()->with('success', 'Fjalëkalimi u ndryshua me sukses.');
    }
}
