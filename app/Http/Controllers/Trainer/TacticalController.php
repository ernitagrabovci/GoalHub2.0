<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\GameMatch;
use App\Models\TacticalScene;
use App\Models\Team;
use App\Services\DeepSeekService;
use Illuminate\Http\Request;
use Exception;

class TacticalController extends Controller
{
    private function ownScene(int $id): TacticalScene
    {
        return TacticalScene::where('id', $id)
            ->where('trainer_id', auth()->id())
            ->firstOrFail();
    }

    public function index()
    {
        $scenes = TacticalScene::where('trainer_id', auth()->id())
            ->latest()
            ->get();
        return view('trainer.tactical.index', compact('scenes'));
    }

    private function matchesWithLineup(): \Illuminate\Database\Eloquent\Collection
    {
        $user = auth()->user();
        $team = in_array($user->role, ['assistant_trainer', 'technical_staff'])
            ? Team::findOrFail($user->team_id)
            : Team::where('trainer_id', $user->id)->firstOrFail();

        return GameMatch::where('team_id', $team->id)
            ->whereHas('lineup', fn($q) => $q->where('type', 'starter'))
            ->orderByDesc('scheduled_at')
            ->get(['id', 'opponent', 'scheduled_at']);
    }

    private function myTemplates(): \Illuminate\Database\Eloquent\Collection
    {
        return TacticalScene::where('trainer_id', auth()->id())
            ->where('is_template', true)
            ->orderBy('title')
            ->get(['id', 'title', 'data']);
    }

    public function create()
    {
        return view('trainer.tactical.editor', [
            'scene'             => null,
            'matchesWithLineup' => $this->matchesWithLineup(),
            'myTemplates'       => $this->myTemplates(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:100',
            'description' => 'nullable|string|max:300',
            'data'        => 'required|string',
            'thumbnail'   => 'nullable|string',
        ]);

        $scene = TacticalScene::create([
            'trainer_id'  => auth()->id(),
            'title'       => $request->title,
            'description' => $request->description,
            'data'        => $request->data,
            'thumbnail'   => $request->thumbnail,
            'is_shared'   => false,
        ]);

        return response()->json(['success' => true, 'id' => $scene->id]);
    }

    public function edit(TacticalScene $tacticalScene)
    {
        abort_unless($tacticalScene->trainer_id === auth()->id(), 403);
        return view('trainer.tactical.editor', [
            'scene'             => $tacticalScene,
            'matchesWithLineup' => $this->matchesWithLineup(),
            'myTemplates'       => $this->myTemplates(),
        ]);
    }

    public function update(Request $request, TacticalScene $tacticalScene)
    {
        abort_unless($tacticalScene->trainer_id === auth()->id(), 403);

        $request->validate([
            'title'       => 'required|string|max:100',
            'description' => 'nullable|string|max:300',
            'data'        => 'required|string',
            'thumbnail'   => 'nullable|string',
        ]);

        $tacticalScene->update([
            'title'       => $request->title,
            'description' => $request->description,
            'data'        => $request->data,
            'thumbnail'   => $request->thumbnail,
        ]);

        return response()->json(['success' => true]);
    }

    public function show(TacticalScene $tacticalScene)
    {
        abort_unless($tacticalScene->trainer_id === auth()->id(), 403);
        return view('trainer.tactical.show', ['scene' => $tacticalScene]);
    }

    public function dataJson(TacticalScene $tacticalScene)
    {
        abort_unless($tacticalScene->trainer_id === auth()->id() && $tacticalScene->is_template, 403);
        return response()->json(['data' => $tacticalScene->data]);
    }

    public function saveAsTemplate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'data'  => 'required|string',
        ]);

        $scene = TacticalScene::create([
            'trainer_id'  => auth()->id(),
            'title'       => $request->title,
            'description' => null,
            'data'        => $request->data,
            'is_template' => true,
            'is_shared'   => false,
        ]);

        return response()->json(['success' => true, 'id' => $scene->id, 'title' => $scene->title]);
    }

    public function deleteTemplate(TacticalScene $tacticalScene)
    {
        abort_unless($tacticalScene->trainer_id === auth()->id() && $tacticalScene->is_template, 403);
        $tacticalScene->delete();
        return response()->json(['success' => true]);
    }

    public function toggleShare(TacticalScene $tacticalScene)
    {
        abort_unless($tacticalScene->trainer_id === auth()->id(), 403);
        $tacticalScene->update(['is_shared' => !$tacticalScene->is_shared]);
        return back()->with('success', $tacticalScene->is_shared ? 'Skena u nda me lojtarët.' : 'Skena u fsheh nga lojtarët.');
    }

    public function destroy(TacticalScene $tacticalScene)
    {
        abort_unless($tacticalScene->trainer_id === auth()->id(), 403);
        $tacticalScene->delete();
        return redirect()->route('trainer.tactical.index')->with('success', 'Skena u fshi.');
    }

    public function aiSuggest(Request $request, DeepSeekService $deepSeek)
    {
        set_time_limit(120);

        $request->validate(['prompt' => 'required|string|max:400', 'team' => 'required|in:red,blue']);

        $team = $request->input('team');
        $side = $team === 'red'
            ? 'The red team attacks left to right. GK at xm≈4, defenders xm 18-30, midfielders xm 35-55, forwards xm 60-95.'
            : 'The blue team attacks right to left. GK at xm≈101, defenders xm 75-90, midfielders xm 50-70, forwards xm 10-45.';

        $system = <<<PROMPT
You are a football tactics expert. Given a tactical instruction, return ONLY a valid JSON object — no explanation, no markdown.

JSON format:
{
  "description": "Overall play description in the user's language (max 10 words)",
  "phases": [
    {
      "label": "Phase name in user's language (3-4 words)",
      "description": "What happens in this phase (max 12 words, user's language)",
      "ball": {"xm": 4, "dym": 0},
      "players": [
        {"num": 1, "xm": 4, "dym": 0},
        ... exactly 11 players
      ],
      "arrows": [
        {"x1m": 50, "dy1m": -10, "x2m": 70, "dy2m": -20, "style": "solid"}
      ]
    }
  ]
}

Rules:
- Generate 3 to 5 phases that narrate the tactical sequence step by step, always ending with the ball at or inside the opponent's goal
- Each phase MUST include ALL 11 player positions (positions shift between phases to show movement)
- ball.xm/dym = position of the ball in that phase (who has it or where it is)
- xm = meters along pitch length (0 = left goal line, 105 = right goal line)
- dym = meters from center line (-34 = top edge, 0 = center, +34 = bottom edge)
- {$side}
- Player num 1 = goalkeeper, 2-5 = defenders, 6-8 = midfielders, 9-11 = forwards
- arrows MUST include: one "dashed" arrow from the ball's current position to its next destination (pass or shot), plus "solid" arrows for any key player runs happening in that phase
- Every phase must have at least 1 arrow; the final phase must have a "dashed" arrow toward the opponent's goal
- Return 1 to 5 arrows per phase relevant to that specific moment
- Return ONLY the JSON object
PROMPT;

        try {
            $data = $deepSeek->chatJson($request->input('prompt'), $system, 4000);
            return response()->json(['success' => true, 'data' => $data, 'team' => $team]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
