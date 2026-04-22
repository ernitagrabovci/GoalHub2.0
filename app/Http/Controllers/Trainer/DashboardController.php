<?php
namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\GameMatch;
use App\Models\Injury;
use App\Models\MembershipFee;
use App\Models\Notification;
use App\Models\Team;
use App\Models\Training;
use App\Models\TrainingAttendance;

class DashboardController extends Controller
{
    public function index()
    {
        $trainer = auth()->user();
        $team    = in_array($trainer->role, ['assistant_trainer', 'technical_staff'])
            ? Team::with('players.user')->find($trainer->team_id)
            : Team::where('trainer_id', $trainer->id)->with('players.user')->first();

        if (!$team) {
            return view('trainer.dashboard', [
                'team'                => null,
                'upcomingTrainings'   => collect(),
                'upcomingMatches'     => collect(),
                'activeInjuries'      => collect(),
                'todayTraining'       => null,
                'todayAttendances'    => collect(),
                'unconfirmedCount'    => 0,
                'pendingMatchReports' => collect(),
                'recentNotifications' => collect(),
                'attendanceRate'      => 0,
                'stats'               => [],
            ]);
        }

        $playerIds = $team->players->pluck('id');

        // --- Stat cards ---
        $totalPlayers  = $team->players->count();
        $injuredCount  = $team->players->where('health_status', 'injured')->count();
        $trainingsMonth = Training::where('team_id', $team->id)
            ->where('scheduled_at', '>=', now()->startOfMonth())
            ->count();
        $matchesUpcoming = GameMatch::where('team_id', $team->id)
            ->where('status', 'upcoming')->count();

        // Prani mesatare % — bazuar në stërvitjet e kaluara të këtij muaji
        $pastTrainingIds = Training::where('team_id', $team->id)
            ->where('scheduled_at', '<', now())
            ->where('scheduled_at', '>=', now()->startOfMonth())
            ->pluck('id');

        $attendanceRate = 0;
        if ($pastTrainingIds->isNotEmpty() && $totalPlayers > 0) {
            $totalExpected = $pastTrainingIds->count() * $totalPlayers;
            $totalPresent  = TrainingAttendance::whereIn('training_id', $pastTrainingIds)
                ->where('status', 'present')
                ->count();
            $attendanceRate = $totalExpected > 0 ? round(($totalPresent / $totalExpected) * 100) : 0;
        }

        $stats = [
            'players'          => $totalPlayers,
            'injured'          => $injuredCount,
            'trainings_month'  => $trainingsMonth,
            'matches_upcoming' => $matchesUpcoming,
            'attendance_rate'  => $attendanceRate,
        ];

        // --- 1.1 Stërvitjet + ndeshjet e ardhshme ---
        $upcomingTrainings = Training::where('team_id', $team->id)
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')->limit(5)->get();

        $upcomingMatches = GameMatch::where('team_id', $team->id)
            ->where('status', 'upcoming')
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')->limit(5)->get();

        // --- 1.2 Stërvitja e sotme ---
        $todayTraining = Training::where('team_id', $team->id)
            ->whereDate('scheduled_at', today())
            ->with(['attendances.player.user'])
            ->first();

        $todayAttendances = collect();
        if ($todayTraining) {
            // Nëse nuk ka attendance records, krijoni automatikisht për çdo lojtar
            $existingPlayerIds = $todayTraining->attendances->pluck('player_id');
            $missingPlayerIds  = $playerIds->diff($existingPlayerIds);
            foreach ($missingPlayerIds as $pid) {
                TrainingAttendance::firstOrCreate(
                    ['training_id' => $todayTraining->id, 'player_id' => $pid],
                    ['status' => 'unconfirmed']
                );
            }
            $todayTraining->load('attendances.player.user');
            $todayAttendances = $todayTraining->attendances->sortBy('player.user.name');
        }

        // --- 1.3 Statusi shëndetësor (lënduar + pezulluar) ---
        $activeInjuries = Injury::whereHas('player', fn($q) => $q->where('team_id', $team->id))
            ->whereIn('status', ['injured', 'rehabilitation'])
            ->with('player.user')->latest()->limit(5)->get();

        $suspendedPlayers = $team->players->where('health_status', 'suspended');

        // --- 1.4 Kërkesat për konfirmim ---
        $unconfirmedCount = TrainingAttendance::whereIn('player_id', $playerIds)
            ->where('status', 'unconfirmed')
            ->whereHas('training', fn($q) => $q->where('scheduled_at', '>=', now()->subDays(7)))
            ->count();

        // Ndeshje të luajtura pa statistika (raportet pritëse)
        $pendingMatchReports = GameMatch::where('team_id', $team->id)
            ->where('status', 'played')
            ->doesntHave('playerStats')
            ->orderBy('scheduled_at', 'desc')
            ->limit(3)->get();

        // --- 1.5 Njoftime të fundit ---
        $recentNotifications = Notification::where('user_id', $trainer->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)->get();

        // --- 1.6 Pagesat e skaduara të ekipit ---
        $overdueFeePlayers = MembershipFee::where('status', 'overdue')
            ->whereHas('player', fn($q) => $q->where('team_id', $team->id))
            ->with('player.user')
            ->orderBy('due_date')
            ->get()
            ->groupBy('player_id');

        return view('trainer.dashboard', compact(
            'team', 'stats', 'upcomingTrainings', 'upcomingMatches',
            'activeInjuries', 'suspendedPlayers', 'todayTraining', 'todayAttendances',
            'unconfirmedCount', 'pendingMatchReports', 'recentNotifications',
            'overdueFeePlayers'
        ));
    }
}
