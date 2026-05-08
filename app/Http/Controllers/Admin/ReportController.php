<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameMatch;
use App\Models\MatchPlayerStat;
use App\Models\MembershipFee;
use App\Models\Player;
use App\Models\Team;
use App\Models\TrainingAttendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // ── Raportet e lojtarëve ──────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Player::with(['user', 'team', 'ratings'])
            ->when($request->team_id, fn($q) => $q->where('team_id', $request->team_id))
            ->when($request->position, fn($q) => $q->where('position', $request->position));

        $players = $query->get()->map(function ($p) {
            $stats = MatchPlayerStat::where('player_id', $p->id)
                ->selectRaw('COUNT(DISTINCT match_id) as matches, SUM(goals) as goals, SUM(assists) as assists, SUM(minutes_played) as minutes, SUM(yellow_cards) as yellow, SUM(red_cards) as red')
                ->first();

            $totalTrainings  = TrainingAttendance::where('player_id', $p->id)->count();
            $presentTrainings= TrainingAttendance::where('player_id', $p->id)->where('status','present')->count();
            $pct = $totalTrainings > 0 ? round($presentTrainings / $totalTrainings * 100) : 0;

            $p->ms           = $stats;
            $p->attendance   = $pct;
            $p->latest_rating= $p->ratings->sortByDesc('rated_at')->first();
            return $p;
        })->sortByDesc(fn($p) => $p->ms->goals ?? 0);

        $teams = Team::orderBy('name')->get();

        // Attendance by team for chart
        $attendanceByTeam = Team::with(['players' => function ($q) use ($request) {
                $q->when($request->position, fn($q2) => $q2->where('position', $request->position));
            }])
            ->when($request->team_id, fn($q) => $q->where('id', $request->team_id))
            ->get()
            ->map(fn($t) => [
                'name'    => $t->name,
                'present' => TrainingAttendance::whereIn('player_id', $t->players->pluck('id'))->where('status','present')->count(),
                'absent'  => TrainingAttendance::whereIn('player_id', $t->players->pluck('id'))->where('status','absent')->count(),
            ]);

        // Goals by position
        $goalsByPosition = Player::join('match_player_stats','players.id','=','match_player_stats.player_id')
            ->when($request->team_id, fn($q) => $q->where('players.team_id', $request->team_id))
            ->when($request->position, fn($q) => $q->where('players.position', $request->position))
            ->select('players.position', DB::raw('SUM(match_player_stats.goals) as total'))
            ->groupBy('players.position')
            ->pluck('total','position');

        return view('admin.reports.index', compact('players', 'teams', 'attendanceByTeam', 'goalsByPosition'));
    }

    // ── Raportet e ndeshjeve ──────────────────────────────────────────
    public function matches(Request $request)
    {
        $query = GameMatch::with('team')
            ->where('status','played')
            ->when($request->team_id, fn($q) => $q->where('team_id', $request->team_id))
            ->when($request->result, function ($q) use ($request) {
                return match($request->result) {
                    'win'  => $q->whereColumn('goals_for','>', 'goals_against'),
                    'draw' => $q->whereColumn('goals_for','=', 'goals_against'),
                    'loss' => $q->whereColumn('goals_for','<', 'goals_against'),
                    default => $q,
                };
            })
            ->orderByDesc('scheduled_at');

        $allPlayed = GameMatch::where('status','played');
        $matches   = $query->get();

        $stats = [
            'total'  => $allPlayed->count(),
            'wins'   => (clone $allPlayed)->whereColumn('goals_for','>','goals_against')->count(),
            'draws'  => (clone $allPlayed)->whereColumn('goals_for','=','goals_against')->count(),
            'losses' => (clone $allPlayed)->whereColumn('goals_for','<','goals_against')->count(),
            'gf'     => (clone $allPlayed)->sum('goals_for'),
            'ga'     => (clone $allPlayed)->sum('goals_against'),
        ];

        // Results by competition
        $byComp = GameMatch::where('status','played')
            ->when($request->team_id, fn($q) => $q->where('team_id', $request->team_id))
            ->select('competition',
                DB::raw('SUM(CASE WHEN goals_for > goals_against THEN 1 ELSE 0 END) as wins'),
                DB::raw('SUM(CASE WHEN goals_for = goals_against THEN 1 ELSE 0 END) as draws'),
                DB::raw('SUM(CASE WHEN goals_for < goals_against THEN 1 ELSE 0 END) as losses')
            )
            ->groupBy('competition')
            ->get();

        $teams = Team::orderBy('name')->get();

        return view('admin.reports.matches', compact('matches','stats','byComp','teams'));
    }

    // ── Raporti i pagesave ────────────────────────────────────────────
    public function finance()
    {
        $feeStats = [
            'paid'    => MembershipFee::where('status','paid')->sum('amount'),
            'delayed' => MembershipFee::whereIn('status',['delayed','critical'])->sum('amount'),
            'unpaid'  => MembershipFee::where('status','unpaid')->sum('amount'),
            'rate'    => MembershipFee::count() > 0
                ? round(MembershipFee::where('status','paid')->count() / MembershipFee::count() * 100) : 0,
        ];

        // 12-month trend
        $trend = collect(range(11,0))->map(function ($i) {
            $m = now()->subMonths($i);
            return [
                'label'  => $m->format('M Y'),
                'income' => MembershipFee::where('status','paid')
                    ->whereMonth('paid_at',$m->month)->whereYear('paid_at',$m->year)->sum('amount'),
                'count'  => MembershipFee::where('status','paid')
                    ->whereMonth('paid_at',$m->month)->whereYear('paid_at',$m->year)->count(),
            ];
        });

        // Fees by team
        $feesByTeam = DB::table('membership_fees')
            ->join('players','membership_fees.player_id','=','players.id')
            ->join('teams','players.team_id','=','teams.id')
            ->select(
                'teams.name as team_name',
                DB::raw('SUM(membership_fees.amount) as total'),
                DB::raw('SUM(CASE WHEN membership_fees.status = "paid" THEN membership_fees.amount ELSE 0 END) as paid')
            )
            ->groupBy('teams.id','teams.name')
            ->orderBy('teams.name')
            ->get();

        return view('admin.reports.finance', compact('feeStats','trend','feesByTeam'));
    }

    // ── Aktiviteti i platformës ───────────────────────────────────────
    public function activity()
    {
        $stats = [
            'today'   => User::whereDate('last_login_at', today())->count(),
            'week'    => User::where('last_login_at','>=', now()->subWeek())->count(),
            'inactive'=> User::where(fn($q) => $q->whereNull('last_login_at')->orWhere('last_login_at','<', now()->subDays(30)))->count(),
            'total'   => User::count(),
        ];

        $recentLogins = User::whereNotNull('last_login_at')
            ->orderByDesc('last_login_at')
            ->limit(20)
            ->get();

        $byRole = User::select('role', DB::raw('COUNT(*) as cnt'))
            ->groupBy('role')
            ->pluck('cnt','role');

        $activeByRole = User::select('role', DB::raw('COUNT(*) as cnt'))
            ->where('last_login_at','>=', now()->subWeek())
            ->groupBy('role')
            ->pluck('cnt','role');

        return view('admin.reports.activity', compact('stats','recentLogins','byRole','activeByRole'));
    }
}
