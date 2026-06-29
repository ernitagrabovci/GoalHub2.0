<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\Competition;
use App\Models\GameMatch;
use App\Models\Team;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index()
    {
        $teams = Team::orderBy('name')->get();

        $upcoming = GameMatch::with('team')
            ->when(request('team_id'), fn($q) => $q->where('team_id', request('team_id')))
            ->where('status', 'upcoming')
            ->orderBy('scheduled_at')
            ->get();

        $played = GameMatch::with(['team', 'playerStats'])
            ->when(request('team_id'), fn($q) => $q->where('team_id', request('team_id')))
            ->where('status', 'played')
            ->orderByDesc('scheduled_at')
            ->paginate(20)
            ->withQueryString();

        $club = Club::first();

        return view('admin.matches.index', compact('upcoming', 'played', 'teams', 'club'));
    }

    public function create()
    {
        $teams        = Team::orderBy('name')->get();
        $competitions = Competition::where('is_active', true)->orderBy('name')->get();
        $club         = Club::first();
        return view('admin.matches.create', compact('teams', 'competitions', 'club'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'team_id'      => 'required|exists:teams,id',
            'opponent'     => 'required|string|max:100',
            'competition'  => 'nullable|string|max:100',
            'venue'        => 'required|in:home,away',
            'scheduled_at' => 'required|date|after:now',
            'transport_at' => 'nullable|date',
            'notes'        => 'nullable|string|max:1000',
        ]);

        $match = GameMatch::create([...$data, 'status' => 'upcoming']);

        return redirect()->route('admin.matches.show', $match)
            ->with('success', 'Ndeshja u shtua.');
    }

    public function show(GameMatch $match)
    {
        $match->load(['team', 'playerStats.player.user', 'lineup.player.user']);
        $club = Club::first();
        return view('admin.matches.show', compact('match', 'club'));
    }

    public function edit(GameMatch $match)
    {
        if ($match->status === 'played') {
            return redirect()->route('admin.matches.show', $match)
                ->with('error', 'Ndeshjet e luajtura nuk mund të editohen. Rezultati vendoset nga trajneri.');
        }

        $teams        = Team::orderBy('name')->get();
        $competitions = Competition::where('is_active', true)->orderBy('name')->get();
        $club         = Club::first();
        return view('admin.matches.edit', compact('match', 'teams', 'competitions', 'club'));
    }

    public function update(Request $request, GameMatch $match)
    {
        if ($match->status === 'played') {
            return redirect()->route('admin.matches.show', $match)
                ->with('error', 'Ndeshjet e luajtura nuk mund të ndryshohen.');
        }

        $data = $request->validate([
            'team_id'      => 'required|exists:teams,id',
            'opponent'     => 'required|string|max:100',
            'competition'  => 'nullable|string|max:100',
            'venue'        => 'required|in:home,away',
            'scheduled_at' => 'required|date',
            'transport_at' => 'nullable|date',
            'notes'        => 'nullable|string|max:1000',
            'status'       => 'required|in:upcoming,played,cancelled',
            'goals_for'    => 'nullable|integer|min:0',
            'goals_against'=> 'nullable|integer|min:0',
        ]);

        if ($data['status'] !== 'played') {
            $data['goals_for']     = null;
            $data['goals_against'] = null;
        }

        $match->update($data);

        return redirect()->route('admin.matches.show', $match)
            ->with('success', 'Ndeshja u përditësua.');
    }

    public function destroy(GameMatch $match)
    {
        if ($match->status === 'played') {
            return redirect()->route('admin.matches.index')
                ->with('error', 'Ndeshjet e luajtura nuk mund të fshihen.');
        }

        $match->delete();
        return redirect()->route('admin.matches.index')
            ->with('success', 'Ndeshja u fshi.');
    }
}
