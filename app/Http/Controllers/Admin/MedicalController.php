<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Injury;
use App\Models\Notification;
use App\Models\Team;

class MedicalController extends Controller
{
    public function index()
    {
        // Mark all injury notifications sent to this admin as read
        Notification::where('user_id', auth()->id())
            ->where('type', 'injury_registered')
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $teams = Team::orderBy('name')->get();

        $injuries = Injury::with(['player.user', 'player.team'])
            ->when(request('team_id'), fn($q) => $q->whereHas('player', fn($q2) => $q2->where('team_id', request('team_id'))))
            ->when(request('status'), fn($q) => $q->where('status', request('status')))
            ->latest('injury_date')
            ->paginate(20)
            ->withQueryString();

        return view('admin.medical.index', compact('injuries', 'teams'));
    }

    public function show(Injury $injury)
    {
        $injury->load(['player.user', 'player.team']);
        return view('admin.medical.show', compact('injury'));
    }
}
