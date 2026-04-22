<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use App\Models\TacticalScene;

class TacticalController extends Controller
{
    public function index()
    {
        $scenes = TacticalScene::where('is_shared', true)
            ->latest()
            ->get();

        return view('player.tactical.index', compact('scenes'));
    }

    public function show(TacticalScene $tacticalScene)
    {
        abort_unless($tacticalScene->is_shared, 404);

        return view('player.tactical.show', ['scene' => $tacticalScene]);
    }
}
