<?php

namespace App\Console\Commands;

use App\Models\TacticalScene;
use App\Models\Team;
use App\Models\User;
use Illuminate\Console\Command;

class GenerateTactic extends Command
{
    protected $signature = 'tactical:generate
                            {title : Titulli i skenës}
                            {--trainer= : ID e trajnerit (default: trainer i parë)}
                            {--formation=4-3-3 : Formacioni: 4-3-3, 4-4-2, 4-2-3-1, 3-5-2}
                            {--pattern=tiki-taka : Modeli: tiki-taka, counter-attack, high-press, possession}
                            {--team=red : Skuadra që sulmon: red, blue}';

    private int $W = 800;
    private int $H = 560;
    private float $pad = 25;

    private array $phaseLabels = [
        ['label' => 'Portieri nis aksionin', 'desc' => 'Topi te portieri, mbrojtësit hapen për pasim'],
        ['label' => 'Pasim te mbrojtësi', 'desc' => 'Portieri i jep mbrojtësit, formohet trekëndëshi i parë'],
        ['label' => 'Rrotullim në mesfushë', 'desc' => 'Mbrojtësi te mesfushori, trekëndësh me krahun'],
        ['label' => 'Kalim në krahun tjetër', 'desc' => 'Ndryshim i shpejtë i krahut të lojës'],
        ['label' => 'Depërtim nga krahu', 'desc' => 'Krahu merr topin, sulmuesi hyn në zonë'],
        ['label' => 'Finalizimi', 'desc' => 'Krosim në zonë dhe goditje deri në portë'],
    ];

    public function handle(): int
    {
        $trainerId = (int) ($this->option('trainer') ?? $this->getFirstTrainerId());
        $trainer   = User::find($trainerId);
        if (!$trainer || !in_array($trainer->role, ['trainer', 'assistant_trainer'])) {
            $this->error("Trainer me ID {$trainerId} nuk u gjet.");
            return 1;
        }

        $title     = $this->argument('title');
        $formation = $this->option('formation');
        $pattern   = $this->option('pattern');
        $side      = $this->option('team');

        $this->info("Gjeneroj: {$title}");
        $this->line("Formacioni: {$formation}, Modeli: {$pattern}, Skuadra: {$side}");

        // Gjenero skenën me të dhëna të plota
        $sceneData = $this->buildScene($formation, $pattern, $side);
        $description = $this->getPatternDescription($pattern, $formation, $side);

        $scene = TacticalScene::create([
            'trainer_id'  => $trainerId,
            'title'       => $title,
            'description' => $description,
            'data'        => json_encode($sceneData),
            'is_shared'   => false,
        ]);

        $this->info("✅ Skena '{$title}' u krijua! ID: {$scene->id}");
        $this->line("Shiko: /trainer/tactical/{$scene->id}");

        return 0;
    }

    private function getPatternDescription(string $pattern, string $formation, string $side): string
    {
        $descriptions = [
            'tiki-taka'    => "Model Tiki-Taka. Ndërtim i lojës nga portieri me pasime të shkurtra, trekëndësha në mesfushë, rrotullim i topit dhe depërtim kur hapet hapësira. Formacioni {$formation}.",
            'counter-attack' => "Kundërsulm i shpejtë. Pasi fiton topin në mesfushë, kalim i shpejtë vertikal me 2-3 pasime, shfrytëzim i hapësirave pas mbrojtjes. Formacioni {$formation}.",
            'high-press'   => "Presing i lartë. Sapo humbet topi, 3-4 lojtarë i hidhen menjëherë kundërshtarit për ta rimarrë topin në zonën kundërshtare. Formacioni {$formation}.",
            'possession'   => "Mbajtje e topit dhe ndërtim i qetë i lojës. Pasime të shkurtra, ndërrim i krahëve të lojës dhe mbajtje e pozicionit. Formacioni {$formation}.",
        ];
        return $descriptions[$pattern] ?? $descriptions['tiki-taka'];
    }

    private function buildScene(string $formation, string $pattern, string $side): array
    {
        // Gjenero pozicionet fillestare të lojtarëve
        $homeFormation = $this->getFormationPositions($formation, true);  // sulmon djathtas
        $awayFormation = $this->getFormationPositions('4-3-3', false);   // mbrohet

        $objects    = [];
        $kfStates   = [];
        $allKfIds   = [];
        $counter    = 0;

        $homeTeam = $side;
        $awayTeam = $side === 'red' ? 'blue' : 'red';

        // Krijo lojtarët e skuadrës su
        $homeLabels = ['PO', 'BDJ', 'QBM', 'QBM', 'BSI', 'MMB', 'MQ', 'MO', 'KDJ', 'SU', 'KSI'];
        foreach ($homeFormation as $i => $pos) {
            $counter++;
            $kfId = 'h' . $counter;
            $allKfIds[] = $kfId;
            $obj = $this->makePlayerObject($kfId, $homeTeam, $counter, $pos['x'], $pos['y'], $homeLabels[$i] ?? '');
            $objects[] = $obj;
            $kfStates[$kfId] = ['left' => $pos['x'], 'top' => $pos['y'], 'angle' => 0, 'scaleX' => 1, 'scaleY' => 1, 'visible' => true];
        }

        // Krijo lojtarët e skuadrës kundërshtare
        $awayLabels = ['PO', 'BDJ', 'QBM', 'QBM', 'BSI', 'MMB', 'MQ', 'MQ', 'KDJ', 'SU', 'KSI'];
        foreach ($awayFormation as $i => $pos) {
            $counter++;
            $kfId = 'a' . ($counter - 11);
            $allKfIds[] = $kfId;
            $obj = $this->makePlayerObject($kfId, $awayTeam, $counter - 11, $pos['x'], $pos['y'], $awayLabels[$i] ?? '');
            $objects[] = $obj;
            $kfStates[$kfId] = ['left' => $pos['x'], 'top' => $pos['y'], 'angle' => 0, 'scaleX' => 1, 'scaleY' => 1, 'visible' => true];
        }

        // Krijo topin
        $ballKfId = 'ball1';
        $allKfIds[] = $ballKfId;
        $objects[] = $this->makeBallObject($ballKfId, $homeFormation[9]['x'] - 10, $homeFormation[9]['y']);  // Tek sulmuesi
        $kfStates[$ballKfId] = ['left' => $homeFormation[9]['x'] - 10, 'top' => $homeFormation[9]['y'], 'angle' => 0, 'scaleX' => 1, 'scaleY' => 1, 'visible' => true];

        // Gjenero fazat me lëvizje sipas modelit taktik
        $phases = $this->generatePatternPhases($pattern, $homeFormation, $awayFormation, $homeTeam, $kfStates, $allKfIds);

        return [
            'version'      => '1.2',
            'isHorizontal' => true,
            'objects'      => $objects,
            'keyframes'    => $phases,
        ];
    }

    private function generatePatternPhases(string $pattern, array $homeForm, array $awayForm, string $homeTeam, array $baseState, array $allKfIds): array
    {
        $generator = 'generate' . str_replace('-', '', ucfirst($pattern)) . 'Phases';
        if (method_exists($this, $generator)) {
            return $this->$generator($homeForm, $awayForm, $homeTeam, $baseState, $allKfIds);
        }
        return $this->generateTikitakaPhases($homeForm, $awayForm, $homeTeam, $baseState, $allKfIds);
    }

    /**
     * Tiki-Taka: pasime të shkurtra, trekëndësha, ndërtim nga portieri
     */
    private function generateTikitakaPhases(array $home, array $away, string $homeTeam, array $baseState, array $allKfIds): array
    {
        $phases = [];
        $h = $home; $a = $away;
        $pad = $this->pad; $W = $this->W; $H = $this->H;
        $cx = $W / 2; $cy = $H / 2;

        // 5 fazat Tiki-Taka
        for ($i = 0; $i < 5; $i++) {
            $state = $baseState;

            // Lëviz lojtarët sipas fazës
            $t = $i / 4; // 0..1 progresion

            // Mbrojtësit avancojnë gradualisht
            $advance = $t * 120; // sa pixel lëvizin përpara

            // Portieri
            $gkX = 50 + $t * 20;
            $state['h1'] = array_merge($state['h1'] ?? [], ['left' => $gkX, 'top' => $cy]);

            // Mbrojtësit zgjerohen dhe avancojnë
            $defX = 140 + $t * 60;
            $state['h2'] = array_merge($state['h2'] ?? [], ['left' => $defX, 'top' => 90]);
            $state['h3'] = array_merge($state['h3'] ?? [], ['left' => $defX + 20, 'top' => 190]);
            $state['h4'] = array_merge($state['h4'] ?? [], ['left' => $defX + 30, 'top' => 340]);
            $state['h5'] = array_merge($state['h5'] ?? [], ['left' => $defX + 30, 'top' => 450]);

            // Mesfushorët — trekëndësha
            $midX = 290 + $t * 100;
            $midSpread = 50 - $t * 15;
            $state['h6'] = array_merge($state['h6'] ?? [], ['left' => $midX, 'top' => $cy]);
            $state['h7'] = array_merge($state['h7'] ?? [], ['left' => $midX - 60, 'top' => $cy - 80 - $t * 20]);
            $state['h8'] = array_merge($state['h8'] ?? [], ['left' => $midX - 60, 'top' => $cy + 80 + $t * 20]);

            // Sulmuesit
            $attX = 490 + $t * 100;
            $state['h9'] = array_merge($state['h9'] ?? [], ['left' => $attX, 'top' => 120 + $t * 20]);
            $state['h10'] = array_merge($state['h10'] ?? [], ['left' => $attX + 30, 'top' => $cy]);
            $state['h11'] = array_merge($state['h11'] ?? [], ['left' => $attX, 'top' => 430 - $t * 20]);

            // Topi lëviz sipas modelit të pasimeve
            $ballPositions = [
                [$gkX, $cy],                             // te portieri
                [$defX + 20, 190],                       // te mbrojtësi
                [$midX, $cy - 40],                        // te mesfushori
                [$midX - 60, $cy + 80 + $t * 20],        // te mesfushori tjetër
                [$attX + 30, $cy - 20],                   // te sulmuesi
            ];
            $state['ball1'] = array_merge($state['ball1'] ?? [], [
                'left' => $ballPositions[$i][0],
                'top' => $ballPositions[$i][1],
            ]);

            $phases[] = [
                'id'       => 'kf' . ($i + 1),
                'label'    => $this->phaseLabels[$i]['label'],
                'duration' => 1000,
                'state'    => $state,
            ];
        }

        return $phases;
    }

    /**
     * Counter-Attack: kalim i shpejtë vertikal
     */
    private function generateCounterattackPhases(array $home, array $away, string $homeTeam, array $baseState, array $allKfIds): array
    {
        $cx = $this->W / 2; $cy = $this->H / 2;
        $state = $baseState;
        $phases = [];

        // Faza 1: Rimarrja e topit në mesfushë
        $state['h6'] = array_merge($state['h6'] ?? [], ['left' => 350, 'top' => $cy - 30]);
        $state['ball1'] = ['left' => 350, 'top' => $cy - 30, 'angle' => 0, 'scaleX' => 1, 'scaleY' => 1, 'visible' => true];
        $phases[] = ['id' => 'kf1', 'label' => 'Rimarrja e topit', 'duration' => 800, 'state' => $state];

        return $phases;
    }

    /**
     * Gjenero formacionin
     */
    private function getFormationPositions(string $formation, bool $attackingRight): array
    {
        $formations = [
            '4-3-3' => [
                [0.05, 0.50],   // GK
                [0.18, 0.14], [0.18, 0.37], [0.18, 0.63], [0.18, 0.86],  // Def
                [0.48, 0.30], [0.48, 0.50], [0.48, 0.70],                   // Mid
                [0.75, 0.18], [0.80, 0.50], [0.75, 0.82],                  // FW
            ],
            '4-4-2' => [
                [0.05, 0.50],
                [0.18, 0.14], [0.18, 0.37], [0.18, 0.63], [0.18, 0.86],
                [0.48, 0.14], [0.48, 0.37], [0.48, 0.63], [0.48, 0.86],
                [0.75, 0.30], [0.75, 0.70],
            ],
            '4-2-3-1' => [
                [0.05, 0.50],
                [0.18, 0.14], [0.18, 0.37], [0.18, 0.63], [0.18, 0.86],
                [0.42, 0.38], [0.42, 0.62],
                [0.55, 0.18], [0.58, 0.50], [0.55, 0.82],
                [0.75, 0.50],
            ],
            '3-5-2' => [
                [0.05, 0.50],
                [0.15, 0.20], [0.15, 0.50], [0.15, 0.80],
                [0.38, 0.10], [0.38, 0.30], [0.38, 0.50], [0.38, 0.70], [0.38, 0.90],
                [0.75, 0.30], [0.75, 0.70],
            ],
        ];

        $pos = $formations[$formation] ?? $formations['4-3-3'];

        if (!$attackingRight) {
            // Pasqyro horizontalisht (për skuadrën kundërshtare)
            $pos = array_map(fn($p) => [1 - $p[0], $p[1]], $pos);
        }

        $pad = $this->pad;
        $W   = $this->W;
        $H   = $this->H;
        return array_map(fn($p) => [
            'x' => $pad + $p[0] * ($W - 2 * $pad),
            'y' => $pad + $p[1] * ($H - 2 * $pad),
        ], $pos);
    }

    private function getFirstTrainerId(): int
    {
        $trainer = User::whereIn('role', ['trainer', 'assistant_trainer'])->first();
        return $trainer?->id ?? 2;
    }

    // ---------- fabric.js object generators ----------

    private function makePlayerObject(string $kfId, string $team, int $num, float $x, float $y, string $label = ''): array
    {
        $isHome = $team === 'red';
        $jersey  = $isHome ? '#e24b4a' : '#185fa5';
        $shorts  = $isHome ? '#8b1a1a' : '#0d3d7a';
        $stroke  = $isHome ? '#c0392b' : '#0d3d7a';

        $groupObjects = [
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
        ];

        if ($label) {
            $groupObjects[] = ['type' => 'i-text', 'text' => $label, 'fontSize' => 8, 'fontWeight' => '600',
                'fill' => '#fff', 'fontFamily' => 'Arial', 'originX' => 'center', 'originY' => 'center',
                'left' => 0, 'top' => 31];
        }

        return [
            'type' => 'group', 'version' => '5.3',
            'originX' => 'center', 'originY' => 'center',
            'left' => $x, 'top' => $y, 'width' => 26, 'height' => 42,
            'scaleX' => 1, 'scaleY' => 1, 'angle' => 0,
            'flipX' => false, 'flipY' => false, 'opacity' => 1,
            'objects' => $groupObjects,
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
                if (strtoupper($ch) === 'Z' || $ch === 'Z') { $result[] = [$ch]; continue; }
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
