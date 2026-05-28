<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\GameMatch;
use App\Models\Training;
use App\Models\TrainingAttendance;
use App\Models\TrainingLibrary;

class TrainingMatchController extends Controller
{
    private function playerTeamId(): int
    {
        return auth()->user()->player()->value('team_id') ?? 0;
    }

    /* ───── Trainings ───── */

    public function trainings()
    {
        $teamId  = $this->playerTeamId();
        $player  = auth()->user()->player;

        // Trego vetëm stërvitjet pas datës së regjistrimit të lojtarit
        $joinedAt = $player->contract_start ?? $player->created_at;

        $trainings = Training::where('team_id', $teamId)
            ->where('scheduled_at', '>=', $joinedAt)
            ->orderBy('scheduled_at', 'desc')
            ->paginate(15);

        $attendanceMap = $player
            ? $player->attendances()->pluck('status', 'training_id')->toArray()
            : [];

        return view('player.trainings.index', compact('trainings', 'attendanceMap'));
    }

    public function showTraining(Training $training)
    {
        abort_if($training->team_id !== $this->playerTeamId(), 403);

        $player     = auth()->user()->player;
        $attendance = $player
            ? TrainingAttendance::where('training_id', $training->id)
                ->where('player_id', $player->id)
                ->first()
            : null;

        return view('player.trainings.show', compact('training', 'attendance'));
    }

    public function reportAbsence(Training $training, \Illuminate\Http\Request $request)
    {
        abort_if($training->team_id !== $this->playerTeamId(), 403);
        abort_if($training->scheduled_at->isPast(), 403);

        $request->validate(['reason' => ['required', 'string', 'max:300']]);

        $player = auth()->user()->player()->firstOrFail();

        TrainingAttendance::updateOrCreate(
            ['training_id' => $training->id, 'player_id' => $player->id],
            ['status' => 'absent', 'reason' => $request->reason, 'confirmed_at' => now()]
        );

        return back()->with('success', 'Mungesa u lajmërua me sukses.');
    }

    public function cancelAbsence(Training $training)
    {
        abort_if($training->team_id !== $this->playerTeamId(), 403);
        abort_if($training->scheduled_at->isPast(), 403);

        $player = auth()->user()->player()->firstOrFail();

        TrainingAttendance::where('training_id', $training->id)
            ->where('player_id', $player->id)
            ->update(['status' => 'unconfirmed', 'reason' => null, 'confirmed_at' => null]);

        return back()->with('success', 'Lajmërimi i mungesës u anulua.');
    }

    /* ───── Academy (view shared only) ───── */

    public function academy()
    {
        $player    = auth()->user()->player;
        $materials = TrainingLibrary::where('is_shared', true)
            ->where('shared_team_id', $player?->team_id)
            ->latest()
            ->paginate(12);

        return view('player.academy.index', compact('materials'));
    }

    public function academyShow(TrainingLibrary $material)
    {
        $player = auth()->user()->player;
        abort_unless($material->is_shared && $material->shared_team_id === $player?->team_id, 403);
        return view('player.academy.show', compact('material'));
    }

    /* ───── Matches ───── */

    public function matches()
    {
        $teamId  = $this->playerTeamId();
        $matches = GameMatch::where('team_id', $teamId)
            ->orderBy('scheduled_at', 'desc')
            ->paginate(15);

        $club = Club::first();
        return view('player.matches.index', compact('matches', 'club'));
    }

    public function showMatch(GameMatch $match)
    {
        abort_if($match->team_id !== $this->playerTeamId(), 403);

        $player = auth()->user()->player;
        $stat   = $player
            ? $match->playerStats()->where('player_id', $player->id)->first()
            : null;

        $match->load(['playerStats.player.user', 'lineup.player.user']);

        return view('player.matches.show', compact('match', 'stat', 'player'));
    }
}
