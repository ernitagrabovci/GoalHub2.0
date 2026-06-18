<?php
namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\GameMatch;
use App\Models\MatchLineup;
use App\Models\MatchPlayerStat;
use App\Models\Player;
use App\Models\Team;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        $match->load(['playerStats.player.user', 'team', 'lineup.player.user']);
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

    public function lineup(GameMatch $match)
    {
        $this->authorizeTeam($match->team_id);
        $team    = $this->trainerTeam();
        $players = $team->players()->with('user')->orderBy('jersey_number')->get();
        $lineup  = $match->lineup()->with('player.user')->get()->keyBy('player_id');
        return view('trainer.matches.lineup', compact('match', 'players', 'lineup'));
    }

    public function saveLineup(Request $request, GameMatch $match)
    {
        $this->authorizeTeam($match->team_id);

        $lineupData = $request->input('lineup', []);

        $starters    = [];
        $substitutes = [];

        foreach ($lineupData as $playerId => $data) {
            $type = $data['type'] ?? 'out';
            if ($type === 'starter') {
                $starters[] = ['player_id' => (int)$playerId, 'position' => $data['position'] ?? null];
            } elseif ($type === 'substitute') {
                $substitutes[] = ['player_id' => (int)$playerId, 'position' => $data['position'] ?? null];
            }
            // 'out' → nuk ruhet në DB
        }

        if (count($starters) > 11) {
            return back()->with('error', 'Maksimumi 11 startues.')->withInput();
        }

        $match->lineup()->delete();

        foreach ($starters as $order => $s) {
            MatchLineup::create([
                'match_id'  => $match->id,
                'player_id' => $s['player_id'],
                'type'      => 'starter',
                'position'  => $s['position'],
                'order'     => $order + 1,
            ]);
        }

        foreach ($substitutes as $order => $s) {
            MatchLineup::create([
                'match_id'  => $match->id,
                'player_id' => $s['player_id'],
                'type'      => 'substitute',
                'position'  => $s['position'],
                'order'     => $order + 1,
            ]);
        }

        $notif = app(NotificationService::class);
        $matchLabel = "vs {$match->opponent} ({$match->scheduled_at->format('d M Y, H:i')})";

        foreach ($starters as $s) {
            $player = Player::with('user')->find($s['player_id']);
            if (!$player) continue;
            $notif->send('lineup_published', 'trainer', "Formacioni {$matchLabel} — Startues", $player->user_id);
            foreach (DB::table('parent_player')->where('player_id', $player->id)->pluck('parent_id') as $pid) {
                $notif->send('lineup_published', 'trainer', "Formacioni: {$player->user->name} — Startues", $pid, $matchLabel);
            }
        }

        foreach ($substitutes as $s) {
            $player = Player::with('user')->find($s['player_id']);
            if (!$player) continue;
            $notif->send('lineup_published', 'trainer', "Formacioni {$matchLabel} — Rezervë", $player->user_id);
            foreach (DB::table('parent_player')->where('player_id', $player->id)->pluck('parent_id') as $pid) {
                $notif->send('lineup_published', 'trainer', "Formacioni: {$player->user->name} — Rezervë", $pid, $matchLabel);
            }
        }

        return redirect()->route('trainer.matches.show', $match)
            ->with('success', 'Formacioni u publikua. Lojtarët u njoftuan.');
    }

    public function lineupJson(GameMatch $match)
    {
        $this->authorizeTeam($match->team_id);
        $match->load('lineup.player.user', 'lineup.player.ratings');

        $starters = $match->lineup
            ->where('type', 'starter')
            ->map(function ($e) {
                $latestRating = $e->player->ratings->sortByDesc('rated_at')->first();
                return [
                    'jersey'      => $e->player->jersey_number,
                    'name'        => $e->player->user->name,
                    'position'    => $e->position ?: ($e->player->position ?? ''),
                    'technique'   => $latestRating?->technique,
                    'physical'    => $latestRating?->physical,
                    'tactics'     => $latestRating?->tactics,
                    'consistency' => $latestRating?->consistency,
                    'teamwork'    => $latestRating?->teamwork,
                ];
            })
            ->values();

        return response()->json([
            'opponent'     => $match->opponent,
            'scheduled_at' => $match->scheduled_at->format('d M Y'),
            'players'      => $starters,
        ]);
    }

    private function authorizeTeam(int $teamId): void
    {
        abort_if($this->trainerTeam()->id !== $teamId, 403);
    }
}
