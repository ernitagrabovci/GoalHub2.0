<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function show()
    {
        $player = auth()->user()->player()->with([
            'team',
            'injuries' => fn($q) => $q->latest(),
            'ratings'  => fn($q) => $q->latest(),
            'fees'     => fn($q) => $q->orderBy('due_date'),
        ])->firstOrFail();

        $attendanceTotal   = $player->attendances()->count();
        $attendancePresent = $player->attendances()->where('status', 'present')->count();
        $attendanceAbsent  = $player->attendances()->where('status', 'absent')->count();
        $attendanceRate    = $attendanceTotal > 0 ? round($attendancePresent / $attendanceTotal * 100) : 0;

        $totalGoals   = $player->matchStats()->sum('goals');
        $totalAssists = $player->matchStats()->sum('assists');
        $totalMatches = $player->matchStats()->count();
        $totalMinutes = $player->matchStats()->sum('minutes_played');
        $totalYellow  = $player->matchStats()->sum('yellow_cards');
        $totalRed     = $player->matchStats()->sum('red_cards');

        $lastRating = $player->ratings->first();

        $feeSummary = [
            'paid'       => $player->fees->where('status', 'paid')->count(),
            'unpaid'     => $player->fees->where('status', 'unpaid')->count(),
            'delayed'    => $player->fees->where('status', 'delayed')->count(),
            'critical'   => $player->fees->where('status', 'critical')->count(),
            'total_paid' => $player->fees->where('status', 'paid')->sum('amount'),
        ];

        return view('player.profile.show', compact(
            'player', 'attendanceRate', 'attendanceTotal', 'attendancePresent', 'attendanceAbsent',
            'totalGoals', 'totalAssists', 'totalMatches', 'totalMinutes', 'totalYellow', 'totalRed',
            'lastRating', 'feeSummary'
        ));
    }
}
