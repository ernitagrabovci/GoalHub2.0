<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Training;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $user   = auth()->user();
        $player = $user->player()->with(['team', 'injuries' => fn($q) => $q->where('status', 'active'), 'ratings' => fn($q) => $q->latest()->limit(5)])->first();

        if (!$player) {
            return view('player.dashboard', ['player' => null, 'stats' => []]);
        }

        $stats = Cache::remember("player_dashboard_{$player->id}", 300, function () use ($player) {
            $totalTrainings   = $player->attendances()->count();
            $attended         = $player->attendances()->where('status', 'present')->count();
            $attendanceRate   = $totalTrainings > 0 ? round($attended / $totalTrainings * 100) : 0;
            $latestRating     = $player->ratings()->latest()->first();
            $unpaidFees       = $player->fees()->where('status', 'unpaid')->count();
            $overdueFees      = $player->fees()->where('status', 'overdue')->count();
            $activeInjuries   = $player->injuries()->whereIn('status', ['injured','rehabilitation'])->count();
            $upcomingTraining = Training::where('team_id', $player->team_id)
                ->where('scheduled_at', '>=', now())
                ->orderBy('scheduled_at')
                ->first();

            return compact('totalTrainings', 'attended', 'attendanceRate', 'latestRating', 'unpaidFees', 'overdueFees', 'activeInjuries', 'upcomingTraining');
        });

        return view('player.dashboard', compact('player', 'stats'));
    }

    public function markNotificationsRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return back();
    }
}
