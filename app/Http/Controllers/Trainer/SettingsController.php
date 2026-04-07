<?php
namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function index()
    {
        return view('trainer.settings.index', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $data = ['name' => $request->name];
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        auth()->user()->update($data);
        return back()->with('success', 'Cilësimet u ruajtën.');
    }
}
