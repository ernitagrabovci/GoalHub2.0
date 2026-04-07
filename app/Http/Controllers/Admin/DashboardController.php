<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameMatch;
use App\Models\Injury;
use App\Models\MembershipFee;
use App\Models\Player;
use App\Models\Team;
use App\Models\Training;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $monthlyIncome = MembershipFee::where('status', 'paid')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');

        $stats = Cache::remember('admin_stats', 300, function () use ($monthlyIncome) {
            return [
                'players'        => Player::count(),
                'teams'          => Team::count(),
                'trainings'      => Training::where('scheduled_at', '>=', now()->startOfMonth())->count(),
                'unpaid_fees'    => MembershipFee::whereIn('status', ['unpaid', 'delayed', 'critical'])->count(),
                'critical_fees'  => MembershipFee::where('status', 'critical')->count(),
                'delayed_fees'   => MembershipFee::whereIn('status', ['delayed', 'critical'])->count(),
                'injured'        => Player::where('health_status', 'injured')->count(),
                'users'          => User::count(),
                'pending_users'  => User::where('is_active', 0)->count(),
                'total_paid'     => MembershipFee::where('status', 'paid')->sum('amount'),
                'monthly_income' => $monthlyIncome,
            ];
        });

        $pendingUsers = User::where('is_active', 0)->latest()->limit(5)->get();

        $teams = Team::withCount('players')->get();
        $maxPlayers = $teams->max('players_count') ?: 1;

        $recentActivity = collect()
            ->merge(
                Player::with(['user', 'team'])->latest()->limit(3)->get()
                    ->map(fn($p) => ['type' => 'player', 'text' => "Lojtari <b>{$p->user->name}</b> u regjistrua — {$p->team->name}", 'time' => $p->created_at, 'color' => '#1a9e5c'])
            )
            ->merge(
                MembershipFee::with(['player.user'])->where('status', 'paid')->latest('paid_at')->limit(3)->get()
                    ->map(fn($f) => ['type' => 'fee', 'text' => "Pagesa <b>€{$f->amount}</b> konfirmuar — {$f->player->user->name}", 'time' => $f->updated_at, 'color' => '#185fa5'])
            )
            ->merge(
                Injury::with(['player.user'])->latest()->limit(2)->get()
                    ->map(fn($i) => ['type' => 'injury', 'text' => "Lëndim i regjistruar — <b>{$i->player->user->name}</b>", 'time' => $i->created_at, 'color' => '#e24b4a'])
            )
            ->sortByDesc('time')
            ->take(6)
            ->values();

        $recentFees     = MembershipFee::with(['player.user'])->whereIn('status', ['delayed', 'critical'])->orderBy('due_date')->limit(5)->get();
        $upcomingMatches = GameMatch::with('team')->where('status', 'upcoming')->where('scheduled_at', '>=', now())->orderBy('scheduled_at')->limit(3)->get();
        $activeInjuries = Injury::with(['player.user'])->whereIn('status', ['injured', 'rehabilitation'])->latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'stats', 'pendingUsers', 'teams', 'maxPlayers',
            'recentActivity', 'recentFees', 'upcomingMatches', 'activeInjuries'
        ));
    }
}
