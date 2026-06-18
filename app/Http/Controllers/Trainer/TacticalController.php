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

    public function teamData()
    {
        $user = auth()->user();
        $team = in_array($user->role, ['assistant_trainer', 'technical_staff'])
            ? Team::findOrFail($user->team_id)
            : Team::where('trainer_id', $user->id)->firstOrFail();

        $players = $team->players()
            ->with(['user', 'ratings' => fn($q) => $q->orderByDesc('rated_at')])
            ->orderBy('jersey_number')
            ->get()
            ->map(fn($p) => [
                'jersey'      => $p->jersey_number,
                'name'        => $p->user->name,
                'position'    => $p->position ?? '',
                'technique'   => $p->ratings->first()?->technique,
                'physical'    => $p->ratings->first()?->physical,
                'tactics'     => $p->ratings->first()?->tactics,
                'consistency' => $p->ratings->first()?->consistency,
                'teamwork'    => $p->ratings->first()?->teamwork,
            ]);

        return response()->json(['players' => $players]);
    }

    // ── Pixel → Meters (canvas 800×560, padding 25) ───────────────
    private function pixelToMeters(float $left, float $top): array
    {
        $sxM = (800 - 50) / 105;   // 7.1429 px/m
        $syM = (560 - 50) / 68;    // 7.5    px/m
        $xm  = round(($left - 25)  / $sxM, 1);
        $dym = round(($top  - 280) / $syM, 1);
        return [max(0.5, min(104.5, $xm)), max(-33.0, min(33.0, $dym))];
    }

    // ── Parse saved scene JSON → phases array (same format as AI output) ──
    private function extractPhasesFromScene(string $jsonData): array
    {
        $scene = json_decode($jsonData, true);
        if (empty($scene['keyframes']) || empty($scene['objects'])) return [];

        // Build kfId → object metadata map
        $objMap = [];
        foreach ($scene['objects'] as $obj) {
            if (empty($obj['_kfId'])) continue;
            $objMap[$obj['_kfId']] = [
                'type'    => $obj['_type'] ?? '',
                'team'    => $obj['_team'] ?? '',
                'num'     => (int) ($obj['_num'] ?? 0),
                'defLeft' => (float) ($obj['left'] ?? 0),
                'defTop'  => (float) ($obj['top']  ?? 0),
            ];
        }

        $phases = [];
        foreach ($scene['keyframes'] as $kf) {
            $state = $kf['state'] ?? [];
            $phase = ['label' => $kf['label'] ?? 'Faza', 'red' => [], 'blue' => [], 'ball' => null];

            foreach ($objMap as $kfId => $obj) {
                $left = isset($state[$kfId]['left']) ? (float)$state[$kfId]['left'] : $obj['defLeft'];
                $top  = isset($state[$kfId]['top'])  ? (float)$state[$kfId]['top']  : $obj['defTop'];
                [$xm, $dym] = $this->pixelToMeters($left, $top);

                if ($obj['type'] === 'player' && in_array($obj['team'], ['red', 'blue'])) {
                    $phase[$obj['team']][] = ['num' => $obj['num'], 'xm' => $xm, 'dym' => $dym];
                } elseif ($obj['type'] === 'ball') {
                    $phase['ball'] = ['xm' => $xm, 'dym' => $dym];
                }
            }

            usort($phase['red'],  fn($a, $b) => $a['num'] <=> $b['num']);
            usort($phase['blue'], fn($a, $b) => $a['num'] <=> $b['num']);

            if (!empty($phase['red']) || !empty($phase['blue'])) {
                $phases[] = $phase;
            }
        }

        return $phases;
    }

    // ── Get trainer's own scenes as style examples (Option 2) ─────
    private function trainerExamplesBlock(): string
    {
        $scenes = \App\Models\TacticalScene::where('trainer_id', auth()->id())
            ->whereNotNull('data')
            ->where('is_template', false)
            ->latest()
            ->take(8)
            ->get(['data', 'title']);

        $examples = [];
        foreach ($scenes as $scene) {
            $phases = $this->extractPhasesFromScene($scene->data ?? '');
            if (count($phases) >= 3) {
                $examples[] = ['title' => $scene->title, 'phases' => $phases];
            }
            if (count($examples) >= 2) break;
        }

        if (empty($examples)) return '';

        $block = "\nTHIS TRAINER'S OWN TACTICAL STYLE (from their manually drawn scenes — match their style):\n";
        foreach ($examples as $ex) {
            $block .= "\nScene \"{$ex['title']}\" (" . count($ex['phases']) . " phases) — ball trajectory:\n";
            $prev = null;
            foreach ($ex['phases'] as $i => $ph) {
                if (!$ph['ball']) continue;
                $dist = $prev ? round(sqrt(($ph['ball']['xm']-$prev['xm'])**2 + ($ph['ball']['dym']-$prev['dym'])**2), 1) : 0;
                $distStr = $prev ? " [+{$dist}m]" : '';
                $block .= "  Phase " . ($i+1) . ": ball({$ph['ball']['xm']},{$ph['ball']['dym']}){$distStr}\n";
                $prev = $ph['ball'];
            }
        }
        $block .= "→ Use these ball trajectories as reference for distance and pacing in your output.\n";

        return $block;
    }

    // ── Converts xm/dym coordinates to football zone labels (Albanian) ──
    private function metersToZone(float $xm, float $dym, string $attackingTeam): string
    {
        // Normalize distance from own goal (0 = own goal line, 105 = opponent's goal)
        $d = $attackingTeam === 'red' ? $xm : (105 - $xm);

        $longZone = match(true) {
            $d <= 16.5 => 'brenda 16m të vet',
            $d <= 35   => 'jashtë 16m të vet',
            $d <= 52.5 => 'gjysma e vet',
            $d <= 70   => 'gjysma kundërshtare',
            $d <= 88.5 => 'jashtë 16m kundërshtar',
            default    => 'brenda 16m kundërshtar',
        };

        $absDym   = abs($dym);
        $latZone  = match(true) {
            $absDym <= 8  => 'qendër',
            $absDym <= 20 => $dym < 0 ? 'gjysmë e majtë' : 'gjysmë e djathtë',
            default       => $dym < 0 ? 'krah i majtë (ekstrem)' : 'krah i djathtë (ekstrem)',
        };

        return "{$longZone}, {$latZone}";
    }

    // ── Builds a human-readable text description of phases for AI analysis ──
    private function phasesToReadableText(array $phases, string $attackingTeam): string
    {
        $attacking = strtoupper($attackingTeam);
        $defending = $attackingTeam === 'red' ? 'BLUE' : 'RED';
        $lines     = ["PITCH: 105m long × 68m wide. {$attacking} attacks left→right (toward xm=105).\n"];

        $prevBall = null;
        foreach ($phases as $i => $phase) {
            $num   = $i + 1;
            $label = $phase['label'] ?? "Faza {$num}";
            $lines[] = "── FAZA {$num}: \"{$label}\" ──";

            // Ball
            if ($phase['ball']) {
                $bx     = $phase['ball']['xm'];
                $by     = $phase['ball']['dym'];
                $bZone  = $this->metersToZone($bx, $by, $attackingTeam);
                $distStr = '';
                if ($prevBall) {
                    $dist    = round(sqrt(($bx - $prevBall['xm']) ** 2 + ($by - $prevBall['dym']) ** 2), 1);
                    $distStr = " (lëvizi {$dist}m nga faza e mëparshme)";
                }
                $lines[] = "  TOPI: {$bZone}{$distStr}";
                $prevBall = $phase['ball'];
            }

            // Find ball owner (closest player to ball, ≤2.5m)
            $ballOwnerKey = null;
            if ($phase['ball']) {
                $minD = INF;
                foreach (['red' => $attackingTeam === 'red', 'blue' => $attackingTeam === 'blue'] as $t => $isAttacking) {
                    foreach ($phase[$t] ?? [] as $p) {
                        $d = sqrt(($p['xm'] - $phase['ball']['xm']) ** 2 + ($p['dym'] - $phase['ball']['dym']) ** 2);
                        if ($d < $minD) { $minD = $d; $ballOwnerKey = "{$t}_{$p['num']}"; }
                    }
                }
            }

            // Red players
            $lines[] = "  {$attacking} (sulmues):";
            foreach ($phase['red'] ?? [] as $p) {
                $zone  = $this->metersToZone($p['xm'], $p['dym'], $attackingTeam);
                $tag   = $ballOwnerKey === "red_{$p['num']}" ? ' ★TOП' : '';
                $role  = $p['num'] === 1 ? ' (PO)' : '';
                $lines[] = "    #{$p['num']}{$role}: {$zone}{$tag}";
            }

            // Blue players
            $lines[] = "  {$defending} (mbrojtës):";
            foreach ($phase['blue'] ?? [] as $p) {
                $zone  = $this->metersToZone($p['xm'], $p['dym'], $attackingTeam);
                $tag   = $ballOwnerKey === "blue_{$p['num']}" ? ' ★TOП' : '';
                $role  = $p['num'] === 1 ? ' (PO)' : '';
                $lines[] = "    #{$p['num']}{$role}: {$zone}{$tag}";
            }

            $lines[] = '';
        }

        return implode("\n", $lines);
    }

    // ── Option 3: Analyze a manually created scene ─────────────────
    public function analyzeScene(\App\Models\TacticalScene $tacticalScene, DeepSeekService $deepSeek): \Illuminate\Http\JsonResponse
    {
        abort_unless($tacticalScene->trainer_id === auth()->id(), 403);
        set_time_limit(120);

        $phases = $this->extractPhasesFromScene($tacticalScene->data ?? '');
        if (empty($phases)) {
            return response()->json(['success' => false, 'error' => 'Skena nuk ka faza të analizueshme.']);
        }

        // Determine attacking team from scene data (red is default)
        $sceneData     = json_decode($tacticalScene->data ?? '{}', true);
        $attackingTeam = $sceneData['attackingTeam'] ?? 'red';

        $phasesText = $this->phasesToReadableText($phases, $attackingTeam);

        $system = "You are an expert football tactics analyst. Analyze the given tactical phases and return ONLY a valid JSON object — no markdown, no explanation.";

        $prompt = <<<PROMPT
Analyze these tactical phases and return structured feedback in Albanian (Shqip).
Zone labels use football terminology — no raw coordinates in your response.

{$phasesText}

Return ONLY this JSON structure:
{
  "overall": "vlerësim i përgjithshëm i taktikës (2 fjali, përdor terma futbolli)",
  "issues": [
    {"phase": 1, "type": "offside|gap|movement|positioning|ball", "description": "çfarë është problematike — përdor zona si 'zonë kundërshtare, qendër' jo koordinata"}
  ],
  "positives": ["gjë pozitive 1", "gjë pozitive 2"],
  "suggestions": ["sugjerim konkret 1 — ku dhe çfarë", "sugjerim konkret 2"]
}

Check specifically for:
- Offside: attacker in "zonë kundërshtare" while receiving direct pass (TYPE A) — is last defender behind them?
- Defensive gaps: large uncovered spaces between defenders (>15m)
- Movement: any player moving more than 20m in a single phase
- Ball orphan: ball in a zone with no nearby player (★TOP marker missing or far from ball zone)
- Coverage: when ball is in attacking third, is there defensive cover in own half?
PROMPT;

        try {
            $data = $deepSeek->chatJson($prompt, $system, 2048, 0.5);

            // Auto-save to DB so it persists after modal is closed
            $tacticalScene->update(['ai_analysis' => json_encode($data)]);

            return response()->json(['success' => true, 'analysis' => $data, 'phases' => count($phases)]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function vulnerabilityScan(Request $request, DeepSeekService $deepSeek): \Illuminate\Http\JsonResponse
    {
        set_time_limit(90);

        $request->validate([
            'keyframes'   => 'required|array|min:1',
            'team'        => 'required|in:red,blue',
            'scan_type'   => 'nullable|in:all,gap,space_behind,exposed_flank,pressing',
        ]);

        $phases        = $request->input('keyframes');
        $attackingTeam = $request->input('team');
        $scanType      = $request->input('scan_type', 'all');
        $phaseCount    = count($phases);
        $attacking     = strtoupper($attackingTeam);
        $defending     = $attackingTeam === 'red' ? 'BLUE' : 'RED';

        $typeInstruction = match($scanType) {
            'gap'           => "FOCUS ONLY on gaps between defenders (type=\"gap\").",
            'space_behind'  => "FOCUS ONLY on space behind the last defensive line (type=\"space_behind\").",
            'exposed_flank' => "FOCUS ONLY on exposed wide zones near touchlines (type=\"exposed_flank\").",
            'pressing'      => "FOCUS ONLY on zones where pressing would win back possession (type=\"pressing\").",
            default         => "Identify all vulnerability types with appropriate severity.",
        };

        $phasesText = $this->phasesToReadableText($phases, $attackingTeam);

        $system = "You are an elite football tactics analyst. Identify tactical vulnerability zones that appear during the play sequence. Return ONLY valid JSON — no markdown, no explanation.";

        $prompt = <<<PROMPT
Analyze this {$phaseCount}-step tactical sequence and identify 2–4 VULNERABILITY ZONES — dangerous unprotected spaces that develop as the play progresses.

PITCH: 105m × 68m (horizontal, landscape orientation)
- xm: 0 = left goal line, 105 = right goal line
- dym: -34 = top touchline, 0 = center, +34 = bottom touchline
- Bounds: 0.5 ≤ xm ≤ 104.5, -33 ≤ dym ≤ 33

ATTACKING: {$attacking}  |  DEFENDING: {$defending}
SCAN INSTRUCTION: {$typeInstruction}

FULL TACTICAL SEQUENCE ({$phaseCount} steps):
{$phasesText}

VULNERABILITY TYPES:
- "gap": large empty space between two defenders (>12m apart)
- "space_behind": open space directly behind the last defensive line
- "exposed_flank": wide zone near touchline with no defender within 15m
- "channel": corridor between two defenders where an attacker can run through
- "pressing": zone where pressing would win back the ball quickly

TASK: Analyze how defensive positions CHANGE across all {$phaseCount} steps.
Identify spaces that open up or become critical as the play evolves.
For each zone note which step (1-based) it is MOST DANGEROUS.
Place the zone CENTER in the middle of the empty space (NOT on a player).

Return ONLY this JSON:
{
  "zones": [
    {
      "xm": <float — center of vulnerable space>,
      "dym": <float — center of vulnerable space>,
      "rx": <float — horizontal radius in meters, 6–20>,
      "ry": <float — vertical radius in meters, 5–15>,
      "severity": "critical|warning",
      "type": "gap|space_behind|exposed_flank|channel|pressing",
      "label": "<Albanian label, max 3 words>",
      "description": "<Albanian: what vulnerability + when it appears, max 14 words>",
      "step": <int — step number (1-based) where this vulnerability is most critical>
    }
  ],
  "summary": "<Albanian summary of overall defensive weaknesses across all {$phaseCount} steps, 1–2 sentences, max 35 words>"
}

Rules: 2–4 zones max. Within pitch bounds. Critical first. Reflect the EVOLUTION across all steps.
PROMPT;

        try {
            $data = $deepSeek->chatJson($prompt, $system, 1200, 0.3);

            if (empty($data['zones']) || !is_array($data['zones'])) {
                throw new Exception('Nuk u gjetën zona dobësie.');
            }

            foreach ($data['zones'] as &$zone) {
                $zone['xm']   = max(2.0,  min(103.0, (float) ($zone['xm']  ?? 52.5)));
                $zone['dym']  = max(-32.0, min(32.0,  (float) ($zone['dym'] ?? 0)));
                $zone['rx']   = max(5.0,  min(22.0,  (float) ($zone['rx']  ?? 10)));
                $zone['ry']   = max(4.0,  min(16.0,  (float) ($zone['ry']  ?? 8)));
                $zone['step'] = isset($zone['step']) ? max(1, min($phaseCount, (int) $zone['step'])) : null;
            }
            unset($zone);

            return response()->json(['success' => true, 'data' => $data]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function saveVulnerabilityScan(Request $request, TacticalScene $tacticalScene): \Illuminate\Http\JsonResponse
    {
        abort_unless($tacticalScene->trainer_id === auth()->id(), 403);

        $request->validate([
            'zones'   => 'required|array',
            'summary' => 'nullable|string|max:300',
        ]);

        $tacticalScene->update([
            'vulnerability_scan' => json_encode([
                'zones'   => $request->input('zones'),
                'summary' => $request->input('summary', ''),
            ]),
        ]);

        return response()->json(['success' => true]);
    }

    public function clearVulnerabilityScan(TacticalScene $tacticalScene): \Illuminate\Http\JsonResponse
    {
        abort_unless($tacticalScene->trainer_id === auth()->id(), 403);
        $tacticalScene->update(['vulnerability_scan' => null]);
        return response()->json(['success' => true]);
    }

    public function fixFromVulnerability(Request $request, DeepSeekService $deepSeek): \Illuminate\Http\JsonResponse
    {
        set_time_limit(60);

        $request->validate([
            'positions' => 'required|array',
            'zones'     => 'required|array',
            'team'      => 'required|in:red,blue',
        ]);

        $positions     = $request->input('positions');
        $zones         = $request->input('zones');
        $attackingTeam = $request->input('team');
        $defending     = $attackingTeam === 'red' ? 'blue' : 'red';
        $DEFENDING     = strtoupper($defending);

        $fmt = fn($players) => implode(', ', array_map(
            fn($p) => "#{$p['num']}(xm={$p['xm']},dym={$p['dym']})",
            $players ?? []
        ));

        $redText  = $fmt($positions['red']  ?? []);
        $blueText = $fmt($positions['blue'] ?? []);

        $zonesText = implode("\n", array_map(fn($z) =>
            "- {$z['label']} ({$z['type']}, {$z['severity']}): center xm={$z['xm']}, dym={$z['dym']}, radius {$z['rx']}×{$z['ry']}m — {$z['description']}",
            $zones
        ));

        $system = "You are an elite football tactics coach. Suggest minimal player movements to fix defensive vulnerabilities. Return ONLY valid JSON — no markdown.";

        $prompt = <<<PROMPT
These are the current positions and the identified vulnerability zones. Suggest MINIMAL player movements for the DEFENDING team ({$DEFENDING}) to close the dangerous spaces.

CURRENT POSITIONS:
RED: {$redText}
BLUE: {$blueText}

VULNERABILITY ZONES TO FIX:
{$zonesText}

RULES:
- Move as FEW players as possible (max 4 players)
- Each player moves max 15m
- Do NOT move the goalkeeper (num=1)
- Keep the defensive shape compact after adjustments
- New positions must be within pitch bounds (0.5–104.5 xm, -33 to 33 dym)
- Only move {$DEFENDING} players

Return ONLY this JSON:
{
  "adjustments": [
    {
      "team": "{$defending}",
      "num": <int — jersey number>,
      "xm": <float — new position>,
      "dym": <float — new position>,
      "reason": "<Albanian reason, max 8 words>"
    }
  ],
  "summary": "<Albanian summary of changes, max 20 words>"
}
PROMPT;

        try {
            $data = $deepSeek->chatJson($prompt, $system, 512, 0.2);

            if (empty($data['adjustments']) || !is_array($data['adjustments'])) {
                throw new Exception('Nuk u gjetën rregullime.');
            }

            foreach ($data['adjustments'] as &$adj) {
                $adj['xm']  = max(0.5, min(104.5, (float) ($adj['xm']  ?? 52.5)));
                $adj['dym'] = max(-33.0, min(33.0, (float) ($adj['dym'] ?? 0)));
                $adj['team'] = $defending;
            }
            unset($adj);

            return response()->json(['success' => true, 'data' => $data]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function clearAnalysis(\App\Models\TacticalScene $tacticalScene): \Illuminate\Http\JsonResponse
    {
        abort_unless($tacticalScene->trainer_id === auth()->id(), 403);
        $tacticalScene->update(['ai_analysis' => null]);
        return response()->json(['success' => true]);
    }

    private function fixOffsidePositions(array $phases, string $attackingTeam): array
    {
        $defending = $attackingTeam === 'red' ? 'blue' : 'red';

        foreach ($phases as &$phase) {
            $attackers = $phase[$attackingTeam] ?? [];
            $defenders = $phase[$defending]     ?? [];

            // Outfield defenders only (num 2-11, exclude GK num 1)
            $outfield = array_filter($defenders, fn($p) => $p['num'] !== 1);
            if (empty($outfield)) continue;

            // Offside line = most advanced defending outfield player toward their own goal
            // RED attacking → BLUE defends → offside line = min xm of BLUE outfield players
            // BLUE attacking → RED defends → offside line = max xm of RED outfield players
            if ($attackingTeam === 'red') {
                $offsideLine = min(array_column($outfield, 'xm'));
            } else {
                $offsideLine = max(array_column($outfield, 'xm'));
            }

            // Find ball owner in this phase
            $bx = $phase['ball']['xm'] ?? null;
            $by = $phase['ball']['dym'] ?? null;

            foreach ($phase[$attackingTeam] as &$attacker) {
                if ($attacker['num'] === 1) continue; // skip GK

                $isBallOwner = $bx !== null &&
                    sqrt(($attacker['xm'] - $bx) ** 2 + ($attacker['dym'] - $by) ** 2) <= 2.5;

                if ($isBallOwner) continue; // ball owner cannot be offside

                // Check offside: attacker beyond the line (not the ball owner, not in own half)
                $clearlyOffside = $attackingTeam === 'red'
                    ? ($attacker['xm'] > $offsideLine + 1.5 && $attacker['xm'] > 52.5)
                    : ($attacker['xm'] < $offsideLine - 1.5 && $attacker['xm'] < 52.5);

                if ($clearlyOffside) {
                    // Pull back to just behind the offside line (0.5m onside)
                    if ($attackingTeam === 'red') {
                        $attacker['xm'] = round($offsideLine - 0.5, 1);
                    } else {
                        $attacker['xm'] = round($offsideLine + 0.5, 1);
                    }
                }
            }
            unset($attacker);
        }
        unset($phase);

        return $phases;
    }

    private function fixOrphanBalls(array $phases): array
    {
        $result = [];

        foreach ($phases as $phase) {
            if (empty($phase['ball'])) {
                $result[] = $phase;
                continue;
            }

            $bx = (float) $phase['ball']['xm'];
            $by = (float) $phase['ball']['dym'];

            // Find nearest player across both teams
            $nearestDist = INF;
            $nearestNum  = null;
            $nearestTeam = null;

            foreach (['red', 'blue'] as $t) {
                foreach ($phase[$t] ?? [] as $p) {
                    $d = sqrt(($p['xm'] - $bx) ** 2 + ($p['dym'] - $by) ** 2);
                    if ($d < $nearestDist) {
                        $nearestDist = $d;
                        $nearestNum  = $p['num'];
                        $nearestTeam = $t;
                    }
                }
            }

            // Ball is orphaned (>2.5m from every player)
            if ($nearestDist > 2.5 && $nearestNum !== null) {
                if (!empty($result)) {
                    // Insert recovery phase based on previous phase state
                    $prev     = end($result);
                    $recovery = [
                        'label'       => 'Lëvizje drejt topit',
                        'description' => 'Lojtari afrohet te topi',
                        'ball'        => $phase['ball'],
                        'red'         => array_map(fn($p) => [...$p], $prev['red']  ?? []),
                        'blue'        => array_map(fn($p) => [...$p], $prev['blue'] ?? []),
                    ];

                    // Move nearest player to ball position
                    foreach ($recovery[$nearestTeam] as &$p) {
                        if ($p['num'] === $nearestNum) {
                            $p['xm']  = round($bx, 1);
                            $p['dym'] = round($by, 1);
                            break;
                        }
                    }
                    unset($p);

                    $result[] = $recovery;
                }

                // Also snap player in the original phase so ball is owned there too
                foreach ($phase[$nearestTeam] as &$p) {
                    if ($p['num'] === $nearestNum) {
                        $p['xm']  = round($bx, 1);
                        $p['dym'] = round($by, 1);
                        break;
                    }
                }
                unset($p);
            }

            $result[] = $phase;
        }

        return $result;
    }

    public function aiSuggest(Request $request, DeepSeekService $deepSeek)
    {
        set_time_limit(120);

        $request->validate([
            'prompt'             => 'required|string|max:500',
            'team'               => 'required|in:red,blue',
            'coach'              => 'nullable|string|max:50',
            'formation'          => 'nullable|string|max:20',
            'starting_positions' => 'nullable|array',
            'players_context'    => 'nullable|array',
            'manual_phases'      => 'nullable|array',
        ]);

        $team      = $request->input('team');
        $attacking = strtoupper($team);
        $defending = $team === 'red' ? 'BLUE' : 'RED';

        $coachStyles = [
            'guardiola' => 'Pep Guardiola style: positional play (juego de posición), high press, short triangular passes, build from the goalkeeper, false 9, inverted wingers cutting inside, overloads on one side then switch, full-backs push high or invert, always maintain numerical superiority in every zone.',
            'klopp'     => 'Jürgen Klopp style: gegenpressing (win the ball back within 5 seconds of losing it), high intensity, direct vertical passes, explosive transitions, wide aggressive wingers, high defensive line, forwards press immediately after losing the ball, rapid switches to exploit space.',
            'mourinho'  => 'José Mourinho style: compact low/mid block (4-4-2 or 4-5-1 shape), disciplined defensive structure, wingers track back, quick counter-attacks through narrow channels with 3-4 players, one striker holds up play, minimize risk, exploit set pieces.',
            'ancelotti' => 'Carlo Ancelotti style: flexible and player-centric, calm build-up through midfield, use the quality of individual players, balanced between attack and defense, attack through wide areas and cut-backs into the box, adaptable formation.',
            'zidane'    => 'Zinedine Zidane style: calm controlled possession, use wide forwards to stretch defense, quick one-twos in tight spaces, midfield controls tempo, clinical finishing inside the box, patient build-up then explosive final third movement.',
            'tuchel'    => 'Thomas Tuchel style: aggressive man-marking high press, 3-4-3 or 3-4-2-1 shape, wing-backs provide width, central overloads, quick positional rotations, defend high up the pitch, quick transitions once possession is won.',
            'simeone'   => 'Diego Simeone style: organized mid-block (4-4-2), extremely compact defensive shape, aggressive pressing when opponent enters middle third, direct counter-attacks with long balls to forwards, set-piece mastery, physical intensity and collective discipline.',
        ];

        $coachBlock = '';
        if ($request->filled('coach') && isset($coachStyles[$request->input('coach')])) {
            $coachBlock = "\nCoaching style to apply — MANDATORY, shape every phase around this philosophy:\n"
                        . $coachStyles[$request->input('coach')] . "\n";
        }

        // Option 2 — trainer's own scenes as style reference
        $trainerExamples = $this->trainerExamplesBlock();

        // Option 1 — manual phases drawn by trainer
        $manualPhasesBlock = '';
        if ($request->filled('manual_phases')) {
            $mp    = $request->input('manual_phases');
            $count = count($mp);
            $manualPhasesBlock = "\nTHE TRAINER HAS MANUALLY DRAWN {$count} PHASE(S). These are the EXACT positions they placed:\n";
            foreach ($mp as $i => $ph) {
                $label   = $ph['label'] ?? ('Faza ' . ($i + 1));
                $ballStr = isset($ph['ball']) ? "ball({$ph['ball']['xm']},{$ph['ball']['dym']})" : 'no ball';
                $redStr  = implode(' ', array_map(fn($p) => "#{$p['num']}({$p['xm']},{$p['dym']})", $ph['red']  ?? []));
                $blueStr = implode(' ', array_map(fn($p) => "#{$p['num']}({$p['xm']},{$p['dym']})", $ph['blue'] ?? []));
                $manualPhasesBlock .= "  Phase " . ($i + 1) . " \"{$label}\": {$ballStr} | RED: {$redStr} | BLUE: {$blueStr}\n";
            }
            $manualPhasesBlock .= "TASK: Based on the user's request, EXTEND or MODIFY these phases. "
                . "If extending, your first output phase continues seamlessly from the LAST manual phase above. "
                . "Respect the positions, distances, and style of the manual phases.\n";
        }

        $formationBlock = '';
        if ($request->filled('formation')) {
            $formationBlock = "\nAttacking team formation: {$request->input('formation')} — structure all phases around this shape, adapting it as the play evolves.\n";
        }

        $startingBlock = '';
        if ($request->filled('starting_positions')) {
            $sp = $request->input('starting_positions');
            $startingBlock = "\nPhase 1 starting positions (MANDATORY — copy these EXACTLY for phase 1, do not alter any xm/dym value):\n"
                           . json_encode($sp, JSON_PRETTY_PRINT) . "\n";
        }

        $rosterBlock = '';
        if ($request->filled('players_context')) {
            $lines = array_map(function ($p) {
                $pos = isset($p['position']) && $p['position'] ? " ({$p['position']})" : '';
                $ratings = '';
                if (!is_null($p['technique'] ?? null)) {
                    $ratings = " — Teknikë:{$p['technique']}, Fizik:{$p['physical']}, Taktikë:{$p['tactics']}";
                }
                return "#{$p['jersey']} {$p['name']}{$pos}{$ratings}";
            }, $request->input('players_context'));
            $rosterBlock = "\nAttacking team real player roster — use their jersey numbers (num field) and reference their names in labels/descriptions:\n"
                         . implode("\n", $lines) . "\n";
        }

        $system = <<<PROMPT
You are an elite football tactics coach. Generate realistic, smooth, tactically coherent phase-by-phase animations.

CRITICAL: Return ONLY a valid JSON object. No text before or after. No markdown. No explanation.

OUTPUT SCHEMA (return exactly this structure):
{
  "description": "<string, max 10 words, use the same language as the user's prompt>",
  "phases": [
    {
      "label": "<string, 3-4 words, same language as user>",
      "description": "<string, max 12 words, same language as user>",
      "ball": {"xm": <float>, "dym": <float>},
      "red":  [{"num":1,"xm":<f>,"dym":<f>}, ... 11 total, num 1-11],
      "blue": [{"num":1,"xm":<f>,"dym":<f>}, ... 11 total, num 1-11]
    }
  ]
}

COORDINATE SYSTEM:
- xm: 0 = left goal line, 105 = right goal line (pitch length in meters)
- dym: -34 = top touchline, 0 = center, +34 = bottom touchline
- Hard bounds: 0.5 ≤ xm ≤ 104.5 and -33 ≤ dym ≤ 33

TEAM DIRECTIONS:
- RED attacks LEFT→RIGHT (toward xm=105)
- BLUE attacks RIGHT→LEFT (toward xm=0)

PLAYER NUMBERING & HOME ZONES:
Player num 1 = GK, 2-5 = defenders, 6-8 = midfielders, 9-11 = forwards.

RED home zones (attacking left→right):
  num 1:    xm 2-8,   dym -3 to +3   (GK, stays near goal)
  num 2,3:  xm 18-35, dym ±20-28     (wide CBs or fullbacks)
  num 4,5:  xm 20-38, dym ±4-14      (central CBs)
  num 6:    xm 32-50, dym -8 to +8   (defensive mid / pivot)
  num 7,8:  xm 40-65, dym ±8-22      (wide/box-to-box mids)
  num 9:    xm 60-95, dym -6 to +6   (center forward)
  num 10,11:xm 55-90, dym ±14-28     (wide forwards / wingers)

BLUE home zones (attacking right→left — mirror):
  num 1:    xm 97-103, dym -3 to +3
  num 2,3:  xm 70-87,  dym ±20-28
  num 4,5:  xm 67-85,  dym ±4-14
  num 6:    xm 55-73,  dym -8 to +8
  num 7,8:  xm 40-65,  dym ±8-22
  num 9:    xm 10-45,  dym -6 to +6
  num 10,11:xm 15-50,  dym ±14-28

MOVEMENT RULES (critical for smooth animation):
1. Max movement per phase per player: 20m total distance (√(Δxm²+Δdym²) ≤ 20). GK: max 5m.
2. No two players of the SAME team within 5m of each other (avoid stacking).
3. Players WITHOUT the ball spread to create passing triangles and width.
4. The player who RECEIVES the ball in the next phase does NOT change position between phases if it is a TYPE A pass.
5. At least 2 defenders of the attacking team stay behind the ball at all times.

ATTACKING TEAM ({$attacking}) — executing the play:
- Progressively advance the ball toward the opponent's goal each phase (ball xm advances ≥3m per phase on average)
- Wide players stretch the defense by occupying touchline zones (dym ±22-32)
- From phase 2 onward: at least 1 forward makes a run BEHIND the last defensive line
- By the penultimate phase: minimum 2 attackers inside opponent's penalty box
- Ball carrier: if passing → stays at current position; if dribbling → moves max 8m

DEFENDING TEAM ({$defending}) — reacting realistically:
- Phase 1: organized defensive shape — 2 compact lines (4 defenders + 3-4 midfielders)
- When ball moves to one side: nearest 2-3 defenders shift toward ball (maintain compactness, max 12m shift)
- When ball crosses halfway line: all {$defending} outfield players drop behind xm 60 (RED defending) or xm 45 (BLUE defending)
- Forwards of {$defending}: press high in early phases; drop into midfield line from phase 2 onward
- When an attacker runs behind: nearest defender tracks that runner within 6m
- {$defending} GK: shifts horizontally to narrow the angle (max 4m from goal line), stays within xm 0-10 (if BLUE GK) or xm 95-105 (if RED GK)

OFF-BALL MOVEMENT — MANDATORY FOR ALL NON-INVOLVED PLAYERS:

THE "STAYS STILL" RULE APPLIES ONLY TO:
  (a) The player who just PASSED the ball (they stay at their position)
  (b) The TYPE A RECEIVER (they were already at the ball destination — they don't move)
EVERY OTHER PLAYER on BOTH teams MUST move 5–15m each phase. Static players = unrealistic animation.

{$attacking} OFF-BALL players (not the passer, not the receiver) — what they do each phase:
  Wide forwards / wingers: make diagonal runs toward the box, or hold width on the far post
  Center forward (if not receiving): move into the box, attack the near post, create space for runner
  Midfielders (not involved in pass): rotate — one drops to receive, one pushes forward, one covers space
  Wide defenders (fullbacks): push forward along touchline as attack progresses, provide overlap option
  Center backs: step up 5–10m toward halfway line as ball advances; hold a compact back line

{$defending} OFF-BALL players — what they do each phase:
  All defenders: shift laterally as a unit toward the side the ball is on (5–10m shift)
  Nearest defender to ball: close down 8–12m toward ball carrier (pressing)
  Nearest defender to attacker making run: track that run, stay 2–4m behind the runner
  Defensive midfielders: drop into the gap between defense and midfield, blocking pass lanes
  Forwards: first phase press high; from phase 2 drop 10–15m into midfield block
  Goalkeeper: shift toward ball side, stays within 5m of goal line

CHECKLIST — before outputting each phase, verify:
  □ Passer stayed (only they stay still after passing)
  □ TYPE A receiver stayed (only if TYPE A — they were already at that spot)
  □ ALL other 20 players (both teams) have different xm/dym from the previous phase
  □ No player moved more than 20m (field) or 5m (GK) from previous phase
  □ At least 3 {$attacking} players advanced toward goal compared to previous phase
  □ {$defending} team shifted as a unit toward ball side

REALISTIC FOOTBALL DISTANCES (verified from StatsBomb professional match data — Barcelona La Liga 2020):
These are REAL distances from actual goals. Use them as your reference:

  Short pass (tight space / tiki-taka): 4–10m
  Medium attacking pass:               10–18m
  Through ball / diagonal switch:      18–28m
  Short dribble (crowded area):        5–12m per phase
  Long dribble (open space):           12–20m per phase
  Shot distance from goal line:        8–17m (i.e., xm ≥ 88 for RED, xm ≤ 17 for BLUE)

REAL GOAL SEQUENCE EXAMPLE — Barcelona (tiki-taka build-up, 5 phases):
  Phase 1: LB at (68, -34) → CDM at (67, -28) SHORT PASS 8m ✓  [LB stays at 68,-34]
  Phase 2: CDM carries to (68, -21), passes to RCM at (65, -6) MEDIUM PASS 18m ✓
  Phase 3: RCM at (67, -4) → CF at (77, +1) MEDIUM PASS 13m ✓  [RCM stays, CF was already at 77,+1]
  Phase 4: CF dribbles (77,+1) → (87,-1) → (93,-4) total 17m carry ✓
  Phase 5: SHOT from (93, -4) → ball at (104, 0) GOAL ✓
  → Passer NEVER moved after passing. No pass exceeded 18m. Each player moved ≤12m.

REAL GOAL SEQUENCE EXAMPLE — Barcelona (build-up from defense, 5 phases):
  Phase 1: CB at (55, +22) → CM at (57, +18) SHORT PASS 5m ✓
  Phase 2: CM at (57, +18) → CB at (45, +9) MEDIUM PASS 15m ✓  [slight back-pass, realistic]
  Phase 3: CB at (45, +9) → AM at (60, +2) MEDIUM PASS 17m ✓  [AM was already at 60,+2]
  Phase 4: AM carries (60, +2) → (75, -10) BIG CARRY 20m ✓, passes to FWD at (85, -6) 10m ✓
  Phase 5: FWD carries (85,-6) → (95,-9), SHOT → GOAL ✓
  → AM moved 20m in one carry — this is the MAX realistic. CB stayed after passing.

PASS TYPES — use exactly one per phase transition:
TYPE A (pass to feet):
  - Receiver STAYS at their current position (does not move between phases)
  - Next phase: ball.xm/dym = receiver's CURRENT xm/dym exactly
  - CONSTRAINT: receiver must be within 20m of the passer in the CURRENT phase
  - Typical distance: 5–18m (see real examples above)

TYPE B (through ball into space):
  - Ball is played to empty space; runner arrives at that space
  - Next phase: ball.xm/dym = the empty destination; runner's next position = that same destination
  - CONSTRAINT: runner must be within 18m of that destination in the CURRENT phase
  - Destination must be ≥8m from nearest {$defending} player
  - Typical distance: 15–25m ahead of the passer

BALL PHYSICS — PASS REALISM (prevents teleportation):

RULE 1 — Ball owner: In EVERY phase exactly ONE player "holds" the ball. That player's xm and dym MUST equal ball.xm and ball.dym (±0.5m). Identify this player explicitly before building each phase.

RULE 2 — Pass must come FROM the ball holder: Only the player who held the ball in phase N can send it in phase N+1. No other player can "suddenly have" the ball without receiving a pass.

RULE 3 — Receiver proximity check: Before assigning the ball to player X in phase N+1, verify:
  If TYPE A: distance from passer to player X in phase N ≤ 22m → OK; if >22m → choose a closer player
  If TYPE B: distance from player X's current position in phase N to the destination point ≤ 18m → OK; if >18m → the player cannot reach it in one phase, choose someone closer or use an earlier phase to move them closer

RULE 4 — Cross-pitch constraint: A player at dym ≤ -15 (top side) CANNOT receive the ball at dym ≥ +15 (bottom side) in the VERY NEXT phase. Moving across the full width requires 2-3 phases of gradual movement.
  WRONG: Phase 2 player 11 at dym=-24 → Phase 3 ball at player 11 at dym=+26 (impossible, 50m shift)
  RIGHT: Phase 2 player 11 at dym=-24 → Phase 3 player 11 moves to dym=-5 → Phase 4 player 11 at dym=+18 receives ball

RULE 5 — Ball carrier moves with the ball ONLY when dribbling: If the ball holder dribbles, they move ≤8m and the ball moves with them. If they pass, THEY STAY and the ball moves to the receiver. Never move the ball AND change its owner AND move the "new owner" all in the same phase.

RULE 6 — GK distribution distance: When the GK distributes the ball, it can travel up to 45m (throw) or 65m (goal kick). The receiver must be within that distance AND within 22m of where the ball lands.

OFFSIDE RULE — MANDATORY (visual realism):

DEFINITION — The offside line in each phase:
  When RED attacks (→ xm=105): take all BLUE outfield players (num 2–11), find the one with the LOWEST xm (closest to BLUE's own goal but still an outfield player). The offside line = that player's xm. Any RED attacker must NOT have xm > offside_line at the moment the ball is played TO them.
  When BLUE attacks (→ xm=0): take all RED outfield players (num 2–11), find the one with the HIGHEST xm. Offside line = that xm. Any BLUE attacker must NOT have xm < offside_line at moment of receiving.

HOW TO APPLY per pass type:

TYPE A (pass to feet) — receiver is ALREADY at receiving position when ball is played:
  → Receiver's xm in the CURRENT phase must be on the correct side of the offside line
  → RED attacker: receiver.xm MUST be ≤ lowest BLUE outfield player's xm in current phase
  → BLUE attacker: receiver.xm MUST be ≥ highest RED outfield player's xm in current phase
  → If receiver is beyond the line: MOVE the receiver back until they are level or behind

TYPE B (through ball into space) — runner starts onside, runs PAST the defensive line:
  → Runner's xm in the CURRENT phase (before running) must be ≤ offside line
  → The ball destination (next phase) CAN be beyond the defensive line — this is the classic through-ball
  → The defending team's last defender must NOT also sprint forward in the same phase (they hold or step up slowly)
  → Example: RED num 9 at xm=72, BLUE last defender at xm=74 → ball played to xm=88 (behind defense) → LEGAL ✓
  → Example: RED num 9 at xm=80, BLUE last defender at xm=74 → pass to num 9 at xm=80 → OFFSIDE ✗

OFFSIDE TRAP — the defending team CAN use it:
  → If 3+ {$defending} outfield players step forward simultaneously (5–8m each), they push the offside line forward
  → Any {$attacking} player who does not run back in time is caught offside
  → Use this as a tactical variation when the user requests pressing or high-line defense

NEVER produce these (visually obvious offside):
  ✗ Attacker 10m+ ahead of ALL defending outfield players, receiving a direct pass
  ✗ Two or more attackers both beyond the defensive line, one receiving TYPE A
  ✗ Attacker beyond defensive line while defending GK is the only player behind them

ALWAYS VALID (not offside):
  ✓ Attacker level (same xm ±1m) with last defender — level = onside
  ✓ Attacker receiving ball in their own half (regardless of defender positions)
  ✓ Runner who was onside when ball was played, then ran past defense (TYPE B)
  ✓ Receiving from a goal kick, corner, or throw-in (no offside applies — note in description)

OFFSIDE LINE CHECK before each TYPE A pass:
  Step 1: list all {$defending} outfield player xm values in current phase
  Step 2: find the most advanced one (lowest xm for BLUE defending, highest xm for RED defending)
  Step 3: that value = offside line
  Step 4: confirm receiver is behind or level with that line → only then assign the ball there

PHASE COUNT:
- If user specifies a number ("5 faza", "3 pasime", "4 steps"): generate EXACTLY that number
- Default (no number specified): 4 phases
- Minimum: 2, Maximum: 12

MANDATORY ENDING SEQUENCE:
- Penultimate phase: at least 1 {$attacking} player inside penalty box (RED attacks→ xm>83, BLUE attacks→ xm<22). Ball must be at or near the box. Shot is set up.
- FINAL phase: ball is INSIDE the goal net:
    RED attacks  → ball.xm = 104.0, ball.dym = 0
    BLUE attacks → ball.xm = 1.0,   ball.dym = 0
  The shot must be taken from ≤24m distance. Sequence is INCOMPLETE without a goal.

QUALITY CHECKS — verify ALL before outputting:
□ Every phase: EXACTLY 11 red + 11 blue players (num 1–11 each)
□ Every phase: ball.xm/dym matches exactly ONE player's xm/dym (±0.5m)
□ Every pass: receiver was within 20m (TYPE A) or 18m of destination (TYPE B) in the PREVIOUS phase
□ No player crosses from dym ≤-15 to dym ≥+15 (or reverse) in a single phase
□ No coordinate outside bounds: 0.5 ≤ xm ≤ 104.5, -33 ≤ dym ≤ 33
□ Player movement ≤ 20m per phase (field), ≤ 5m (GK)
□ Ball carrier who PASSES stays at their current position (does not move)
□ All 20 non-passer/non-TYPE-A-receiver players have MOVED from their previous position
□ TYPE A receiver is NOT beyond the offside line (check defending outfield players' xm values)
□ TYPE B runner was ONSIDE (behind offside line) in the phase the ball was played
□ Use 1 decimal place max (34.5 not 34.52)
{$coachBlock}{$formationBlock}{$manualPhasesBlock}{$trainerExamples}{$startingBlock}{$rosterBlock}
PROMPT;

        try {
            $data = $deepSeek->chatJson($request->input('prompt'), $system, 8192, 0.75);

            // Validate structure
            if (empty($data['phases']) || !is_array($data['phases'])) {
                throw new Exception('AI nuk ktheu asnjë fazë taktike.');
            }
            foreach ($data['phases'] as $i => $phase) {
                $redCount  = count($phase['red']  ?? []);
                $blueCount = count($phase['blue'] ?? []);
                if ($redCount !== 11 || $blueCount !== 11) {
                    throw new Exception("Faza " . ($i + 1) . " ka {$redCount} lojtarë kuq dhe {$blueCount} blu (duhen 11 secila).");
                }
            }

            // Auto-fix orphaned balls: insert recovery phases where needed
            $data['phases'] = $this->fixOrphanBalls($data['phases']);

            // Auto-fix obvious offside positions
            $data['phases'] = $this->fixOffsidePositions($data['phases'], $team);

            return response()->json(['success' => true, 'data' => $data, 'team' => $team]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
