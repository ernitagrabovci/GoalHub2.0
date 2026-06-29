<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TacticalScene;
use App\Models\Team;
use App\Models\User;
use App\Services\DeepSeekService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TacticalApiController extends Controller
{
    /**
     * Gjeneron një skenë taktike nga përshkrimi në tekst.
     *
     * Body:
     *   prompt    (string, required) - Përshkrimi i taktikës
     *   title     (string, optional) - Titulli i skenës
     *   team      (string, optional) - "red" ose "blue" (default: red)
     *   formation (string, optional) - "4-3-3", "4-4-2", etj.
     *   coach     (string, optional) - Stili i trajnerit
     *   phases    (int, optional)    - Numri i fazave (default: 4)
     */
    public function generate(Request $request, DeepSeekService $deepSeek): JsonResponse
    {
        $request->validate([
            'prompt'    => 'required|string|max:1000',
            'title'     => 'nullable|string|max:100',
            'team'      => 'nullable|in:red,blue',
            'formation' => 'nullable|string|max:20',
            'coach'     => 'nullable|string|max:50',
            'phases'    => 'nullable|integer|min:2|max:8',
        ]);

        set_time_limit(120);

        $team      = $request->input('team', 'red');
        $attacking = strtoupper($team);
        $numPhases = $request->input('phases', 4);
        $title     = $request->input('title', $request->input('prompt'));

        // Ndërto prompt-in për DeepSeek
        $coachBlock = '';
        $coachStyles = [
            'guardiola' => 'Pep Guardiola: positional play, short triangles, build from GK, overload one side then switch.',
            'klopp'     => 'Jürgen Klopp: gegenpressing, direct vertical passes, explosive transitions, high intensity.',
            'mourinho'  => 'José Mourinho: compact low block, quick counters, disciplined shape, minimize risk.',
            'ancelotti' => 'Carlo Ancelotti: flexible, player-centric, balanced, wide attacks with cut-backs.',
            'zidane'    => 'Zinedine Zidane: controlled possession, wide forwards, quick one-twos, clinical finishing.',
            'simeone'   => 'Diego Simeone: organized mid-block, compact shape, direct counters, set-piece threat.',
        ];
        if ($request->filled('coach') && isset($coachStyles[$request->input('coach')])) {
            $coachBlock = "\nStyle: {$coachStyles[$request->input('coach')]}\n";
        }

        $formationBlock = $request->filled('formation')
            ? "\nFormation: {$request->input('formation')}\n"
            : '';

        $prompt = <<<PROMPT
Generate a tactical sequence with EXACTLY {$numPhases} phases in the same language as the user's prompt.

User request: {$request->input('prompt')}
{$coachBlock}{$formationBlock}
RED attacks LEFT→RIGHT (toward xm=105). BLUE attacks RIGHT→LEFT (toward xm=0).

Return ONLY valid JSON:
{"description":"<summary>","phases":[
  {"label":"<phase name>","description":"<what happens>",
   "ball":{"xm":<float>,"dym":<float>},
   "red":[{"num":1,"xm":<f>,"dym":<f>},...11 players],
   "blue":[{"num":1,"xm":<f>,"dym":<f>},...11 players]}
]}

Rules: xm 0-105, dym -34 to +34. Max 20m movement per player per phase.
Ball xm advances ≥3m per phase toward opponent goal.
Players spread to form passing triangles. GK stays near goal (xm 2-8 for red).
Keep all 22 players in every phase. No stacking (same team players ≥5m apart).
PROMPT;

        try {
            $system = 'You are an elite football tactics coach. Return ONLY valid JSON. No markdown, no explanation, no text outside the JSON object.';
            $response = $deepSeek->chat($prompt, $system, 4096, 0.5);

            $parsed = json_decode($response, true);
            if (!$parsed || !isset($parsed['phases'])) {
                // Nëse përgjigja nuk është JSON, provo ta nxjerrësh
                preg_match('/\{.*\}/s', $response, $matches);
                if (!empty($matches)) {
                    $parsed = json_decode($matches[0], true);
                }
            }

            if (!$parsed || !isset($parsed['phases']) || count($parsed['phases']) === 0) {
                return response()->json([
                    'success' => false,
                    'error'   => 'AI nuk arriti të gjenerojë taktikën. Provo një përshkrim tjetër.',
                ], 422);
            }

            // Konverto fazat e AI në formatin e skenës
            $phases   = $parsed['phases'];
            $objects  = [];
            $kfStates = [];
            $allKfIds = [];
            $counter  = 0;

            // Krijo lojtarët nga faza e parë
            $firstPhase = $phases[0];

            // Red team
            foreach ($firstPhase['red'] as $player) {
                $counter++;
                $kfId = 'p' . $counter;
                $allKfIds[] = $kfId;
                list($x, $y) = $this->metersToPixels($player['xm'], $player['dym']);
                $objects[] = $this->makePlayerObject($kfId, 'red', $player['num'], $x, $y);
            }

            // Blue team
            foreach ($firstPhase['blue'] as $player) {
                $counter++;
                $kfId = 'a' . ($counter - 11);
                $allKfIds[] = $kfId;
                list($x, $y) = $this->metersToPixels($player['xm'], $player['dym']);
                $objects[] = $this->makePlayerObject($kfId, 'blue', $player['num'], $x, $y);
            }

            // Top
            $ballKfId = 'b1';
            $allKfIds[] = $ballKfId;
            list($bx, $by) = $this->metersToPixels($firstPhase['ball']['xm'], $firstPhase['ball']['dym']);
            $objects[] = $this->makeBallObject($ballKfId, $bx, $by);

            // Ndërto keyframes
            $keyframes = [];
            foreach ($phases as $i => $phase) {
                $state = [];

                // Red
                foreach ($phase['red'] as $player) {
                    $kfId = 'p' . $player['num'];
                    list($x, $y) = $this->metersToPixels($player['xm'], $player['dym']);
                    $state[$kfId] = ['left' => $x, 'top' => $y, 'angle' => 0, 'scaleX' => 1, 'scaleY' => 1, 'visible' => true];
                }

                // Blue
                foreach ($phase['blue'] as $player) {
                    $kfId = 'a' . $player['num'];
                    list($x, $y) = $this->metersToPixels($player['xm'], $player['dym']);
                    $state[$kfId] = ['left' => $x, 'top' => $y, 'angle' => 0, 'scaleX' => 1, 'scaleY' => 1, 'visible' => true];
                }

                // Top
                list($bx, $by) = $this->metersToPixels($phase['ball']['xm'], $phase['ball']['dym']);
                $state[$ballKfId] = ['left' => $bx, 'top' => $by, 'angle' => 0, 'scaleX' => 1, 'scaleY' => 1, 'visible' => true];

                $keyframes[] = [
                    'id'       => 'kf' . ($i + 1),
                    'label'    => $phase['label'] ?? ('Faza ' . ($i + 1)),
                    'duration' => 1000,
                    'state'    => $state,
                ];
            }

            $sceneData = json_encode([
                'version'      => '1.2',
                'isHorizontal' => true,
                'objects'      => $objects,
                'keyframes'    => $keyframes,
            ]);

            $description = $parsed['description'] ?? mb_substr($title, 0, 200);

            $scene = TacticalScene::create([
                'trainer_id'  => auth()->id() ?: 2,
                'title'       => $title,
                'description' => $description,
                'data'        => $sceneData,
                'is_shared'   => false,
            ]);

            return response()->json([
                'success'   => true,
                'scene'     => [
                    'id'          => $scene->id,
                    'title'       => $scene->title,
                    'url'         => url('/trainer/tactical/' . $scene->id),
                    'phases'      => count($keyframes),
                    'description' => $description,
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error'   => 'Gabim gjatë gjenerimit: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Liston të gjitha skenat e trajnerit të kyçur.
     */
    public function scenes(Request $request): JsonResponse
    {
        $scenes = TacticalScene::where('trainer_id', auth()->id() ?: 2)
            ->orderByDesc('created_at')
            ->get(['id', 'title', 'description', 'created_at', 'is_shared']);

        return response()->json([
            'success' => true,
            'scenes'  => $scenes->map(fn($s) => [
                'id'          => $s->id,
                'title'       => $s->title,
                'description' => $s->description,
                'url'         => url('/trainer/tactical/' . $s->id),
                'created_at'  => $s->created_at->toIso8601String(),
                'is_shared'   => $s->is_shared,
            ]),
        ]);
    }

    /**
     * Shfaq detajet e një skene.
     */
    public function show(int $id): JsonResponse
    {
        $scene = TacticalScene::where('trainer_id', auth()->id())->find($id);
        if (!$scene) {
            return response()->json(['success' => false, 'error' => 'Skena nuk u gjet.'], 404);
        }

        $data = json_decode($scene->data, true);

        return response()->json([
            'success' => true,
            'scene'   => [
                'id'          => $scene->id,
                'title'       => $scene->title,
                'description' => $scene->description,
                'url'         => url('/trainer/tactical/' . $scene->id),
                'phases'      => count($data['keyframes'] ?? []),
                'objects'     => count($data['objects'] ?? []),
                'has_ai_analysis' => !empty($scene->ai_analysis),
            ],
        ]);
    }

    /**
     * Fshin një skenë.
     */
    public function destroy(int $id): JsonResponse
    {
        $scene = TacticalScene::where('trainer_id', auth()->id())->find($id);
        if (!$scene) {
            return response()->json(['success' => false, 'error' => 'Skena nuk u gjet.'], 404);
        }

        $scene->delete();

        return response()->json(['success' => true, 'message' => 'Skena u fshi.']);
    }

    // ── Helper methods ─────────────────────────────────────────

    private function metersToPixels(float $xm, float $dym): array
    {
        // Canvas: 800×560, padding 25
        // Pitch real: 105m × 68m
        $x = 25 + ($xm / 105) * (800 - 50);
        $y = 280 + ($dym / 34) * (560 - 50) / 2;
        return [round($x, 1), round($y, 1)];
    }

    private function makePlayerObject(string $kfId, string $team, int $num, float $x, float $y): array
    {
        $isHome = $team === 'red';
        $jersey = $isHome ? '#e24b4a' : '#185fa5';
        $shorts = $isHome ? '#8b1a1a' : '#0d3d7a';
        $stroke = $isHome ? '#c0392b' : '#0d3d7a';

        return [
            'type' => 'group', 'version' => '5.3',
            'originX' => 'center', 'originY' => 'center',
            'left' => $x, 'top' => $y, 'width' => 26, 'height' => 42,
            'scaleX' => 1, 'scaleY' => 1, 'angle' => 0,
            'flipX' => false, 'flipY' => false, 'opacity' => 1,
            'objects' => [
                ['type' => 'path', 'path' => $this->parseSvg('M -6 -5 L -12 -1 L -13 8 L -9 9 L -6 13 L 6 13 L 9 9 L 13 8 L 12 -1 L 6 -5 Q 4 -7 2.5 -9 A 3 3 0 0 0 -2.5 -9 Q -4 -7 -6 -5 Z'),
                 'fill' => $jersey, 'stroke' => $stroke, 'strokeWidth' => 1.5,
                 'originX' => 'center', 'originY' => 'center', 'left' => 0, 'top' => 0, 'width' => 26, 'height' => 22],
                ['type' => 'path', 'path' => $this->parseSvg('M -8 13 L -9 23 L -2 23 L -2 17 L 2 17 L 2 23 L 9 23 L 8 13 Z'),
                 'fill' => $shorts, 'stroke' => $stroke, 'strokeWidth' => 1,
                 'originX' => 'center', 'originY' => 'center', 'left' => 0, 'top' => 18, 'width' => 18, 'height' => 10],
                ['type' => 'circle', 'radius' => 6, 'fill' => '#f0c8a0', 'stroke' => '#c8a070', 'strokeWidth' => 1,
                 'originX' => 'center', 'originY' => 'center', 'left' => 0, 'top' => -17],
                ['type' => 'i-text', 'text' => (string) $num, 'fontSize' => $num > 9 ? 10 : 14, 'fontWeight' => 'bold',
                 'fill' => '#fff', 'fontFamily' => 'Arial', 'originX' => 'center', 'originY' => 'center', 'left' => 0, 'top' => 3],
            ],
            '_kfId' => $kfId, '_type' => 'player', '_team' => $team, '_num' => $num,
            '_jerseyColor' => $jersey, '_shortsColor' => $shorts,
        ];
    }

    private function makeBallObject(string $kfId, float $x, float $y): array
    {
        return [
            'type' => 'group', 'version' => '5.3',
            'originX' => 'center', 'originY' => 'center',
            'left' => $x, 'top' => $y, 'width' => 18, 'height' => 18,
            'scaleX' => 1, 'scaleY' => 1, 'angle' => 0,
            'flipX' => false, 'flipY' => false, 'opacity' => 1,
            'objects' => [
                ['type' => 'circle', 'radius' => 9, 'fill' => '#f5f5f5', 'stroke' => '#2a2a2a', 'strokeWidth' => 1.5,
                 'originX' => 'center', 'originY' => 'center', 'left' => 0, 'top' => 0],
                ['type' => 'path', 'path' => $this->parseSvg('M 0 -3.4 L 3.2 -1.1 L 2 2.7 L -2 2.7 L -3.2 -1.1 Z'),
                 'fill' => '#2a2a2a', 'originX' => 'center', 'originY' => 'center', 'left' => 0, 'top' => 0],
                ['type' => 'circle', 'radius' => 1.6, 'fill' => '#2a2a2a', 'originX' => 'center', 'originY' => 'center', 'left' => 0, 'top' => -6],
                ['type' => 'circle', 'radius' => 1.6, 'fill' => '#2a2a2a', 'originX' => 'center', 'originY' => 'center', 'left' => 5.7, 'top' => -1.9],
                ['type' => 'circle', 'radius' => 1.6, 'fill' => '#2a2a2a', 'originX' => 'center', 'originY' => 'center', 'left' => 3.5, 'top' => 4.9],
                ['type' => 'circle', 'radius' => 1.6, 'fill' => '#2a2a2a', 'originX' => 'center', 'originY' => 'center', 'left' => -3.5, 'top' => 4.9],
                ['type' => 'circle', 'radius' => 1.6, 'fill' => '#2a2a2a', 'originX' => 'center', 'originY' => 'center', 'left' => -5.7, 'top' => -1.9],
            ],
            '_kfId' => $kfId, '_type' => 'ball',
        ];
    }

    private function parseSvg(string $d): array
    {
        $result = [];
        $i = 0; $len = strlen($d);
        while ($i < $len) {
            while ($i < $len && ($d[$i] === ' ' || $d[$i] === ',')) $i++;
            if ($i >= $len) break;
            $ch = $d[$i];
            if (preg_match('/[MLQCAZTmlqcazt]/', $ch)) {
                $i++;
                if (strtoupper($ch) === 'Z') { $result[] = [$ch]; continue; }
                $params = [];
                while ($i < $len) {
                    while ($i < $len && ($d[$i] === ' ' || $d[$i] === ',')) $i++;
                    if ($i >= $len) break;
                    if (preg_match('/[MLQCAZTmlqcazt]/', $d[$i])) break;
                    $start = $i;
                    if ($d[$i] === '-' || $d[$i] === '+') $i++;
                    while ($i < $len && (ctype_digit($d[$i]) || $d[$i] === '.')) $i++;
                    if ($start < $i) $params[] = (float) substr($d, $start, $i - $start);
                    else $i++;
                }
                $result[] = array_merge([$ch], $params);
            } else { $i++; }
        }
        return $result;
    }
}
