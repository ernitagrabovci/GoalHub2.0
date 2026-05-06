<?php
namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trainer\StoreRatingRequest;
use App\Models\GameMatch;
use App\Models\MembershipFee;
use App\Models\Player;
use App\Models\PlayerRating;
use App\Models\Team;
use App\Models\Training;
use App\Services\AttendanceService;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function __construct(private AttendanceService $attendanceService) {}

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
        $team->load([
            'players' => fn($q) => $q->whereHas('user', fn($u) => $u->where('is_active', true)),
            'players.user',
            'players.ratings',
            'players.injuries',
            'players.attendances',
            'players.fees' => fn($q) => $q->whereYear('month', now()->year)
                                          ->whereMonth('month', now()->month),
        ]);

        // Numri total i stërvitjeve të ekipit (për llogaritjen e pranisë %)
        $totalTrainings = \App\Models\Training::where('team_id', $team->id)
            ->where('attendance_finalized', true)
            ->count();

        return view('trainer.team.index', compact('team', 'totalTrainings'));
    }

    public function show(Player $player)
    {
        $team = $this->trainerTeam();
        abort_if($player->team_id !== $team->id, 403);

        $teamPlayers = $team->players()->with('user')->orderBy('jersey_number')->get();

        $player->load(['user', 'team', 'ratings', 'injuries', 'attendances', 'matchStats']);

        $stats = [
            'matches'      => $player->matchStats->count(),
            'goals'        => $player->matchStats->sum('goals'),
            'assists'      => $player->matchStats->sum('assists'),
            'yellow_cards' => $player->matchStats->sum('yellow_cards'),
            'red_cards'    => $player->matchStats->sum('red_cards'),
            'minutes'      => $player->matchStats->sum('minutes_played'),
        ];

        $totalTrainings    = \App\Models\Training::where('team_id', $team->id)->where('attendance_finalized', true)->count();
        $presentCount      = $player->attendances->where('status', 'present')->count();
        $stats['prani']    = $totalTrainings > 0 ? round(($presentCount / $totalTrainings) * 100) : 0;

        $lastRating = $player->ratings->sortByDesc('rated_at')->first();

        return view('trainer.team.show', compact('player', 'teamPlayers', 'stats', 'lastRating', 'totalTrainings'));
    }

    public function rate(Player $player)
    {
        $team = $this->trainerTeam();
        abort_if($player->team_id !== $team->id, 403);
        $player->load('user');

        $contextType  = request('context_type', 'general');
        $contextId    = request('context_id');
        $contextLabel = null;

        if ($contextType === 'training' && $contextId) {
            $ctx = Training::find($contextId);
            $contextLabel = $ctx ? 'Stërvitja — ' . $ctx->scheduled_at->format('d M Y') : null;
        } elseif ($contextType === 'match' && $contextId) {
            $ctx = GameMatch::find($contextId);
            $contextLabel = $ctx ? 'Ndeshja — ' . $ctx->opponent : null;
        }

        return view('trainer.team.rate', compact('player', 'contextType', 'contextId', 'contextLabel'));
    }

    public function ratings()
    {
        $team    = $this->trainerTeam();
        $players = $team->players()
            ->whereHas('user', fn($u) => $u->where('is_active', true))
            ->with(['user', 'ratings' => fn($q) => $q->latest('rated_at')])
            ->orderBy('jersey_number')
            ->get();

        return view('trainer.team.ratings', compact('team', 'players'));
    }

    public function attendance(Request $request)
    {
        $team      = $this->trainerTeam();

        // Vetëm stërvitjet pa prezencë të finalizuar, renditur nga më e afërt
        $trainings = Training::where('team_id', $team->id)
            ->where('attendance_finalized', false)
            ->orderBy('scheduled_at')
            ->get();

        $selected = null;
        if ($request->training_id) {
            $selected = $trainings->firstWhere('id', (int) $request->training_id);
        }
        if (!$selected) {
            $selected = $trainings->first();
        }

        if ($selected) {
            $this->attendanceService->initializeForTraining($selected);
            $selected->load(['attendances.player.user']);
        }

        return view('trainer.team.attendance', compact('team', 'trainings', 'selected'));
    }

    public function saveTeamAttendance(Request $request)
    {
        $team     = $this->trainerTeam();
        $training = Training::where('team_id', $team->id)
            ->where('id', $request->training_id)
            ->where('attendance_finalized', false)
            ->firstOrFail();

        // Ruaj statuset
        foreach ($request->attendance ?? [] as $playerId => $data) {
            $this->attendanceService->confirmAttendance(
                $training->id, $playerId,
                $data['status'] ?? 'unconfirmed',
                null
            );
        }

        // Finalizoje — largohet nga dropdown
        $training->update(['attendance_finalized' => true]);

        // Gjej stërvitjen tjetër të pafinalizuar
        $next = Training::where('team_id', $team->id)
            ->where('attendance_finalized', false)
            ->orderBy('scheduled_at')
            ->first();

        $redirect = route('trainer.team.attendance');
        if ($next) {
            $redirect .= '?training_id=' . $next->id;
        }

        return redirect($redirect)->with('success', 'Prezenca u ruajt me sukses.');
    }

    public function attendanceHistory(Request $request)
    {
        $team      = $this->trainerTeam();
        $typeLabels = ['tactical'=>'Taktikë','physical'=>'Fizike','recovery'=>'Rikuperim','regular'=>'Rregullt'];

        $trainings = Training::where('team_id', $team->id)
            ->where('attendance_finalized', true)
            ->withCount([
                'attendances as present_count' => fn($q) => $q->where('status', 'present'),
                'attendances as absent_count'  => fn($q) => $q->where('status', 'absent'),
                'attendances as total_count',
            ])
            ->orderByDesc('scheduled_at')
            ->get();

        return view('trainer.team.attendance_history', compact('trainings', 'typeLabels'));
    }

    public function attendanceHistoryShow(Training $training)
    {
        $team = $this->trainerTeam();
        abort_if($training->team_id !== $team->id, 403);

        $training->load(['attendances.player.user']);
        $typeLabels = ['tactical'=>'Taktikë','physical'=>'Fizike','recovery'=>'Rikuperim','regular'=>'Rregullt'];

        return view('trainer.team.attendance_history_show', compact('training', 'typeLabels'));
    }

    public function updateAttendanceHistory(Request $request, Training $training)
    {
        $team = $this->trainerTeam();
        abort_if($training->team_id !== $team->id, 403);

        foreach ($request->attendance ?? [] as $playerId => $data) {
            $this->attendanceService->confirmAttendance(
                $training->id, $playerId,
                $data['status'] ?? 'unconfirmed',
                null
            );
        }

        return redirect()->route('trainer.team.attendance.history')
            ->with('success', 'Prezenca u përditësua.');
    }

    public function storeRating(StoreRatingRequest $request, Player $player)
    {
        $team = $this->trainerTeam();
        abort_if($player->team_id !== $team->id, 403);

        $validated = $request->validated();

        PlayerRating::create([
            ...$validated,
            'player_id'    => $player->id,
            'trainer_id'   => auth()->id(),
            'context_type' => $validated['context_type'] ?? 'general',
            'context_id'   => $validated['context_id'] ?? null,
        ]);

        $contextType = $validated['context_type'] ?? 'general';
        $contextId   = $validated['context_id'] ?? null;

        if ($contextType === 'training' && $contextId) {
            return redirect()->route('trainer.trainings.show', $contextId)
                ->with('success', 'Vlerësimi i ' . $player->user->name . ' u ruajt.');
        }
        if ($contextType === 'match' && $contextId) {
            return redirect()->route('trainer.matches.show', $contextId)
                ->with('success', 'Vlerësimi i ' . $player->user->name . ' u ruajt.');
        }

        return redirect()->route('trainer.team.ratings')->with('success', 'Vlerësimi i ' . $player->user->name . ' u ruajt.');
    }
}
