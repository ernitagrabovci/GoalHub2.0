<?php

namespace App\Http\Controllers\Guardian;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\GameMatch;
use App\Models\Player;
use App\Models\Training;

class ChildController extends Controller
{
    private function child(int $playerId): Player
    {
        $child = auth()->user()->children()->findOrFail($playerId);
        return $child;
    }

    public function show(int $playerId)
    {
        $child = $this->child($playerId);
        $child->load(['team', 'injuries', 'ratings' => fn($q) => $q->latest(), 'fees' => fn($q) => $q->orderBy('due_date')]);

        $attendanceTotal   = $child->attendances()->count();
        $attendancePresent = $child->attendances()->where('status', 'present')->count();
        $attendanceAbsent  = $child->attendances()->where('status', 'absent')->count();
        $attendanceRate    = $attendanceTotal > 0 ? round($attendancePresent / $attendanceTotal * 100) : 0;

        $totalGoals   = $child->matchStats()->sum('goals');
        $totalAssists = $child->matchStats()->sum('assists');
        $totalMatches = $child->matchStats()->count();
        $totalMinutes = $child->matchStats()->sum('minutes_played');
        $totalYellow  = $child->matchStats()->sum('yellow_cards');
        $totalRed     = $child->matchStats()->sum('red_cards');

        $lastRating = $child->ratings->first();

        $feeSummary = [
            'paid'       => $child->fees->where('status', 'paid')->count(),
            'unpaid'     => $child->fees->where('status', 'unpaid')->count(),
            'delayed'    => $child->fees->where('status', 'delayed')->count(),
            'critical'   => $child->fees->where('status', 'critical')->count(),
            'total_paid' => $child->fees->where('status', 'paid')->sum('amount'),
        ];

        return view('parent.child.show', compact(
            'child', 'attendanceRate', 'attendanceTotal', 'attendancePresent', 'attendanceAbsent',
            'totalGoals', 'totalAssists', 'totalMatches', 'totalMinutes', 'totalYellow', 'totalRed',
            'lastRating', 'feeSummary'
        ));
    }

    public function attendance(int $playerId)
    {
        $child = $this->child($playerId);
        $attendances = $child->attendances()->with('training')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('parent.child.attendance', compact('child', 'attendances'));
    }

    public function ratings(int $playerId)
    {
        $child   = $this->child($playerId);
        $ratings = $child->ratings()->with('trainer')->latest()->paginate(10);

        return view('parent.child.ratings', compact('child', 'ratings'));
    }

    public function fees(int $playerId)
    {
        $child = $this->child($playerId);
        $fees  = $child->fees()->orderBy('due_date', 'desc')->paginate(20);

        return view('parent.child.fees', compact('child', 'fees'));
    }

    public function trainings(int $playerId)
    {
        $child     = $this->child($playerId);
        $joinedAt  = $child->contract_start ?? $child->created_at;

        $trainings = Training::where('team_id', $child->team_id)
            ->where('scheduled_at', '>=', $joinedAt)
            ->orderBy('scheduled_at', 'desc')
            ->paginate(15);

        $attendanceMap = $child->attendances()->pluck('status', 'training_id')->toArray();

        return view('parent.child.trainings', compact('child', 'trainings', 'attendanceMap'));
    }

    public function matches(int $playerId)
    {
        $child   = $this->child($playerId);
        $matches = GameMatch::where('team_id', $child->team_id)
            ->orderBy('scheduled_at', 'desc')
            ->paginate(15);

        $club = Club::first();

        return view('parent.child.matches', compact('child', 'matches', 'club'));
    }
}
