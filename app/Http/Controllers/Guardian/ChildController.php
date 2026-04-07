<?php

namespace App\Http\Controllers\Guardian;

use App\Http\Controllers\Controller;
use App\Models\Player;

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
        $attendanceRate    = $attendanceTotal > 0 ? round($attendancePresent / $attendanceTotal * 100) : 0;

        $totalGoals   = $child->matchStats()->sum('goals');
        $totalAssists = $child->matchStats()->sum('assists');
        $totalMatches = $child->matchStats()->count();

        return view('parent.child.show', compact(
            'child', 'attendanceRate', 'attendanceTotal', 'attendancePresent',
            'totalGoals', 'totalAssists', 'totalMatches'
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
}
