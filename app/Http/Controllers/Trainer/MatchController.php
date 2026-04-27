<?php
namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\GameMatch;
use App\Models\MatchPlayerStat;
use App\Models\Team;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    private function trainerTeam(): Team
    {
        $user = auth()->user();
        if (in_array($user->role, ['assistant_trainer', 'technical_staff'])) {
            return Team::findOrFail($user->team_id);
        }
        return Team::where('trainer_id', $user->id)->firstOrFail();
    }

    public function index()
    {
        $team = $this->trainerTeam();

        $upcoming = GameMatch::where('team_id', $team->id)
            ->where('status', 'upcoming')
            ->orderBy('scheduled_at')
            ->get();

        $played = GameMatch::where('team_id', $team->id)
            ->where('status', 'played')
            ->with(['playerStats'])
            ->orderByDesc('scheduled_at')
            ->get();

        $club = Club::first();
        return view('trainer.matches.index', compact('upcoming', 'played', 'team', 'club'));
    }

    public function show(GameMatch $match)
    {
        $this->authorizeTeam($match->team_id);
        $match->load(['playerStats.player.user', 'team']);
        $club = Club::first();
        return view('trainer.matches.show', compact('match', 'club'));
    }

    public function stats(GameMatch $match)
    {
        $this->authorizeTeam($match->team_id);
        $team    = $this->trainerTeam();
        $players = $team->players()->with('user')->orderBy('jersey_number')->get();
        $match->load('playerStats.player.user', 'team');
        $club = Club::first();
        return view('trainer.matches.stats', compact('match', 'players', 'club'));
    }

    public function saveStats(Request $request, GameMatch $match)
    {
        abort_if(in_array(auth()->user()->role, ['assistant_trainer','technical_staff']), 403);
        $this->authorizeTeam($match->team_id);
        abort_unless($match->scheduled_at->isPast(), 403);

        $request->validate([
            'goals_for'     => ['required', 'integer', 'min:0', 'max:99'],
            'goals_against' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $match->update([
            'goals_for'     => $request->goals_for,
            'goals_against' => $request->goals_against,
            'status'        => 'played',
        ]);

        foreach ($request->stats ?? [] as $playerId => $data) {
            MatchPlayerStat::updateOrCreate(
                ['match_id' => $match->id, 'player_id' => $playerId],
                [
                    'goals'          => $data['goals'] ?? 0,
                    'assists'        => $data['assists'] ?? 0,
                    'minutes_played' => $data['minutes_played'] ?? null,
                    'yellow_cards'   => $data['yellow_cards'] ?? 0,
                    'red_cards'      => $data['red_cards'] ?? 0,
                    'rating'         => $data['rating'] ?? null,
                ]
            );
        }

        return redirect()->route('trainer.matches.show', $match)->with('success', 'Rezultati dhe statistikat u ruajtën.');
    }

    private function authorizeTeam(int $teamId): void
    {
        abort_if($this->trainerTeam()->id !== $teamId, 403);
    }
}
