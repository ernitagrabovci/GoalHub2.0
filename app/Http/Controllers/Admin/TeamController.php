<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTeamRequest;
use App\Http\Requests\Admin\UpdateTeamRequest;
use App\Models\Club;
use App\Models\GameMatch;
use App\Models\Player;
use App\Models\Team;
use App\Models\User;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::with(['trainer', 'players'])->orderBy('name')->get();
        $stats = $this->buildStats($teams);
        return view('admin.teams.index', compact('teams', 'stats'));
    }

    public function create()
    {
        $trainers          = User::where('role', 'trainer')->orderBy('name')->get();
        $assistantTrainers = User::where('role', 'assistant_trainer')->orderBy('name')->get();
        $teams             = Team::with('players')->orderBy('name')->get();
        $stats             = $this->buildStats($teams);
        return view('admin.teams.create', compact('trainers', 'assistantTrainers', 'stats', 'teams'));
    }

    public function store(StoreTeamRequest $request)
    {
        $club = Club::first();
        $club->teams()->create($request->validated());
        return redirect()->route('admin.teams.index')->with('success', 'Ekipi u shtua.');
    }

    public function show(Team $team)
    {
        $team->load(['trainer', 'players.user']);
        $allTeams = Team::orderBy('name')->get();

        // Match stats
        $played  = GameMatch::where('team_id', $team->id)->where('status', 'played')->get();
        $wins    = $played->filter(fn($m) => $m->goals_for > $m->goals_against)->count();
        $losses  = $played->filter(fn($m) => $m->goals_for < $m->goals_against)->count();
        $draws   = $played->count() - $wins - $losses;
        $goalsFor = $played->sum('goals_for');
        $goalsAgainst = $played->sum('goals_against');
        $matchStats = compact('wins', 'losses', 'draws', 'goalsFor', 'goalsAgainst') + ['total' => $played->count()];

        $teams = Team::with('players')->orderBy('name')->get();
        $stats = $this->buildStats($teams);

        return view('admin.teams.show', compact('team', 'allTeams', 'matchStats', 'stats'));
    }

    public function edit(Team $team)
    {
        $trainers          = User::where('role', 'trainer')->orderBy('name')->get();
        $assistantTrainers = User::where('role', 'assistant_trainer')->orderBy('name')->get();
        $teams             = Team::with('players')->orderBy('name')->get();
        $stats             = $this->buildStats($teams);
        return view('admin.teams.edit', compact('team', 'trainers', 'assistantTrainers', 'stats', 'teams'));
    }

    public function update(UpdateTeamRequest $request, Team $team)
    {
        $team->update($request->validated());
        return redirect()->route('admin.teams.show', $team)->with('success', 'Ekipi u përditësua.');
    }

    public function destroy(Team $team)
    {
        $team->delete();
        return redirect()->route('admin.teams.index')->with('success', 'Ekipi u fshi.');
    }

    public function transfers()
    {
        $teams   = Team::with('players.user')->orderBy('name')->get();
        $players = Player::with(['user', 'team'])->whereHas('team')->orderBy('team_id')->get();
        $stats   = $this->buildStats($teams);
        return view('admin.teams.transfers', compact('teams', 'players', 'stats'));
    }

    public function doTransfer()
    {
        $playerId = request('player_id');
        $newTeamId = request('team_id');

        $player = Player::with('team')->findOrFail($playerId);
        $newTeam = Team::findOrFail($newTeamId);

        if ($player->team_id === (int) $newTeamId) {
            return back()->with('error', 'Lojtari është tashmë në këtë ekip.');
        }

        $player->update(['team_id' => $newTeamId]);
        return back()->with('success', "{$player->user->name} u transferua te {$newTeam->name}.");
    }

    public function statistics()
    {
        $teams = Team::with('players')->orderBy('name')->get();
        $stats = $this->buildStats($teams);

        $tableData = $teams->map(function ($team) {
            $played  = GameMatch::where('team_id', $team->id)->where('status', 'played')->get();
            $wins    = $played->filter(fn($m) => $m->goals_for > $m->goals_against)->count();
            $losses  = $played->filter(fn($m) => $m->goals_for < $m->goals_against)->count();
            $draws   = $played->count() - $wins - $losses;
            return [
                'team'    => $team,
                'matches' => $played->count(),
                'wins'    => $wins,
                'losses'  => $losses,
                'draws'   => $draws,
                'gf'      => $played->sum('goals_for'),
                'ga'      => $played->sum('goals_against'),
                'players' => $team->players->count(),
            ];
        });

        return view('admin.teams.statistics', compact('teams', 'stats', 'tableData'));
    }

    private function buildStats($teams): array
    {
        return [
            'total_teams'    => $teams->count(),
            'total_players'  => $teams->sum(fn($t) => $t->players->count()),
            'total_trainers' => User::where('role', 'trainer')->count(),
            'season'         => $teams->first()?->season ?? '—',
        ];
    }
}
