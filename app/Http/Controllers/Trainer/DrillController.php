<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Drill;
use App\Services\DeepSeekService;
use Illuminate\Http\Request;

class DrillController extends Controller
{
    public function aiGenerate(Request $request, DeepSeekService $deepSeek)
    {
        $request->validate([
            'prompt' => 'required|string|max:1000',
        ]);

        set_time_limit(120);

        $prompt = <<<PROMPT
You are a football drill generator. Create a training drill based on the user's description.

User request: {$request->input('prompt')}

Canvas: 800×560px, padding 25, usable 750×510. Pitch horizontal (goals left-right).

Return ONLY valid JSON:
{
  "title": "<short title>",
  "description": "<brief description>",
  "category": "passing|shooting|dribbling|defense|fitness|possession|coordination|other",
  "duration_minutes": <number>,
  "repetitions": <number>,
  "drill_data": {
    "objects": [
      {"type":"player","team":"red|blue|yellow","num":<1-11>,"left":<px>,"top":<px>},
      {"type":"cone","left":<px>,"top":<px>},
      {"type":"ball","left":<px>,"top":<px>},
      {"type":"arrow","from":<objIndex>,"to":<objIndex>,"style":"solid|dashed","color":"#ffffff"}
    ],
    "phases": [
      {"label":"<phase>","movements":{ "<objIndex>":{"left":<px>,"top":<px>} }}
    ]
  }
}

RULES:
- arrows: from/to refer to the index (0-based) in the objects array. solid=movement, dashed=pass.
- phases: optional. If drill has sequential steps, each phase shows where objects move.
- Keep it simple: max 10 objects. Players min 60px apart.
PROMPT;

        try {
            $response = $deepSeek->chat($prompt, 'You are a football drill generator. Return ONLY valid JSON.', 4096, 0.5);

            // Extract JSON from response
            preg_match('/\{.*\}/s', $response, $matches);
            $parsed = !empty($matches) ? json_decode($matches[0], true) : null;

            if (!$parsed || !isset($parsed['drill_data'])) {
                return response()->json([
                    'success' => false,
                    'error' => 'AI nuk arriti të gjenerojë ushtrimin. Provo një përshkrim më të detajuar.',
                ], 422);
            }

            // Përpunim fleksibël — AI mund të kthejë formate të ndryshme
            $objects = [];
            $phases  = [];

            // Formati ynë: drill_data.objects
            if (isset($parsed['drill_data']['objects'])) {
                $objects = $parsed['drill_data']['objects'];
                $phases  = $parsed['drill_data']['phases'] ?? [];
            }
            // Formati alternativ: drill.phases[].players + cones + arrows
            elseif (isset($parsed['drill']['phases'])) {
                $drillPhases = $parsed['drill']['phases'];
                // Nxjerr lojtarët dhe konet nga faza e parë
                if (!empty($drillPhases[0]['players'])) {
                    foreach ($drillPhases[0]['players'] as $p) {
                        $objects[] = ['type' => 'player', 'team' => 'red', 'num' => $p['id'] ?? 1, 'left' => $p['x'] ?? 400, 'top' => $p['y'] ?? 280];
                    }
                }
                if (!empty($drillPhases[0]['cones'])) {
                    foreach ($drillPhases[0]['cones'] as $c) {
                        $objects[] = ['type' => 'cone', 'left' => $c['x'] ?? 400, 'top' => $c['y'] ?? 280];
                    }
                }
                // Shigjetat — konverto nga formati {from,to} në indekse
                $objCount = count($objects);
                $seenArrows = [];
                foreach ($drillPhases as $pi => $phase) {
                    if (!empty($phase['arrows'])) {
                        foreach ($phase['arrows'] as $a) {
                            $fromIdx = ($a['from'] ?? 0) - 1;
                            $toIdx   = ($a['to'] ?? 0) - 1;
                            if ($fromIdx >= 0 && $toIdx >= 0 && $fromIdx < $objCount && $toIdx < $objCount) {
                                $key = $fromIdx . '-' . $toIdx;
                                if (!isset($seenArrows[$key])) {
                                    $seenArrows[$key] = true;
                                    $objects[] = ['type' => 'arrow', 'from' => $fromIdx, 'to' => $toIdx, 'style' => 'dashed', 'color' => '#ffffff'];
                                }
                            }
                        }
                    }
                    // Krijo fazat me lëvizje
                    $movements = [];
                    if (!empty($phase['players'])) {
                        foreach ($phase['players'] as $p) {
                            $idx = ($p['id'] ?? 1) - 1;
                            if ($idx >= 0 && $idx < $objCount) {
                                $movements[(string)$idx] = ['left' => $p['x'] ?? 400, 'top' => $p['y'] ?? 280];
                            }
                        }
                    }
                    $phases[] = ['label' => $phase['description'] ?? ('Faza ' . ($pi + 1)), 'movements' => $movements];
                }
            }
            // Formati i tretë: phases direkte me players + movements
            elseif (isset($parsed['phases']) && is_array($parsed['phases'])) {
                foreach ($parsed['phases'] as $pi => $phase) {
                    if ($pi === 0 && !empty($phase['players'])) {
                        foreach ($phase['players'] as $p) {
                            $objects[] = ['type' => 'player', 'team' => 'red', 'num' => count($objects) + 1, 'left' => $p['x'] ?? 400, 'top' => $p['y'] ?? 280];
                        }
                    }
                }
            }

            return response()->json([
                'success'     => true,
                'title'       => $parsed['title'] ?? $parsed['drill']['name'] ?? 'Stërvitje',
                'description' => $parsed['description'] ?? $parsed['drill']['description'] ?? '',
                'category'    => $parsed['category'] ?? 'other',
                'duration'    => $parsed['duration_minutes'] ?? 10,
                'repetitions' => $parsed['repetitions'] ?? 5,
                'objects'     => $objects,
                'phases'      => $phases,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gabim: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function index()
    {
        $drills = Drill::where('trainer_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('trainer.drills.index', compact('drills'));
    }

    public function create()
    {
        $drill = new \App\Models\Drill();
        return view('trainer.drills.editor', compact('drill'));
    }

    public function show(Drill $drill)
    {
        abort_unless($drill->trainer_id === auth()->id(), 403);
        return view('trainer.drills.editor', compact('drill'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:200',
            'description'   => 'nullable|string|max:500',
            'category'      => 'nullable|string|max:100',
            'duration_minutes' => 'nullable|integer|min:1|max:180',
            'repetitions'   => 'nullable|integer|min:1|max:99',
            'data'          => 'nullable|string',
            'thumbnail'     => 'nullable|string',
        ]);

        $drill = Drill::create([
            'trainer_id'      => auth()->id(),
            'title'           => $request->title,
            'description'     => $request->description,
            'category'        => $request->category,
            'duration_minutes'=> $request->duration_minutes,
            'repetitions'     => $request->repetitions,
            'data'            => $request->data,
            'thumbnail'       => $request->thumbnail,
        ]);

        return response()->json(['success' => true, 'id' => $drill->id]);
    }

    public function update(Request $request, Drill $drill)
    {
        abort_unless($drill->trainer_id === auth()->id(), 403);

        $request->validate([
            'title'         => 'required|string|max:200',
            'description'   => 'nullable|string|max:500',
            'category'      => 'nullable|string|max:100',
            'duration_minutes' => 'nullable|integer|min:1|max:180',
            'repetitions'   => 'nullable|integer|min:1|max:99',
            'data'          => 'nullable|string',
            'thumbnail'     => 'nullable|string',
        ]);

        $drill->update($request->only([
            'title', 'description', 'category',
            'duration_minutes', 'repetitions', 'data', 'thumbnail',
        ]));

        return response()->json(['success' => true]);
    }

    public function destroy(Drill $drill)
    {
        abort_unless($drill->trainer_id === auth()->id(), 403);
        $drill->delete();
        return redirect()->route('trainer.drills.index')
            ->with('success', 'Ushtrimi u fshi.');
    }
}
