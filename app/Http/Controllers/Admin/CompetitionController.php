<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use Illuminate\Http\Request;

class CompetitionController extends Controller
{
    public function index()
    {
        $competitions = Competition::orderBy('name')->get();
        return view('admin.competitions.index', compact('competitions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:competitions,name'],
            'type' => ['required', 'in:league,cup,friendly'],
        ]);
        Competition::create($request->only('name', 'type'));
        return back()->with('success', 'Kompetizioni u shtua me sukses.');
    }

    public function toggle(Competition $competition)
    {
        $competition->update(['is_active' => !$competition->is_active]);
        return back()->with('success', 'Statusi u ndryshua.');
    }

    public function destroy(Competition $competition)
    {
        $competition->delete();
        return back()->with('success', 'Kompetizioni u fshi.');
    }
}
