<?php

namespace Database\Seeders;

use App\Models\GameMatch;
use App\Models\MatchPlayerStat;
use App\Models\MembershipFee;
use App\Models\Player;
use App\Models\PlayerRating;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TeamATestSeeder extends Seeder
{
    public function run(): void
    {
        $team = Team::where('name', 'Ekipi i Parë A')->first();

        if (!$team) {
            $names = Team::pluck('name')->implode(', ');
            $this->command->error("Ekipi nuk u gjet! Ekipet ekzistuese: {$names}");
            return;
        }

        $trainer = User::where('email', 'trainer@goalhub.com')->first();
        if (!$trainer) {
            $trainer = User::where('role', 'trainer')->first();
        }

        // ── 1. PLOTËSO LOJTARËT DERI NË 11 ─────────────────────────────

        $needed = [
            ['name' => 'Liridon Berisha',  'email' => 'liridon@goalhub.com',  'jersey' => 1,  'position' => 'PO', 'dob' => '1998-03-12'],
            ['name' => 'Flamur Morina',    'email' => 'flamur@goalhub.com',   'jersey' => 2,  'position' => 'MB', 'dob' => '1999-07-24'],
            ['name' => 'Besart Krasniqi',  'email' => 'besart@goalhub.com',   'jersey' => 3,  'position' => 'MB', 'dob' => '2000-11-05'],
            ['name' => 'Visar Thaqi',      'email' => 'visar@goalhub.com',    'jersey' => 4,  'position' => 'MB', 'dob' => '1997-01-18'],
            ['name' => 'Kushtrim Latifi',  'email' => 'kushtrim@goalhub.com', 'jersey' => 6,  'position' => 'MB', 'dob' => '2001-09-30'],
            ['name' => 'Valmir Gashi',     'email' => 'valmir@goalhub.com',   'jersey' => 10, 'position' => 'ML', 'dob' => '1999-05-15'],
            ['name' => 'Erion Shabani',    'email' => 'erion@goalhub.com',    'jersey' => 11, 'position' => 'ML', 'dob' => '2000-08-22'],
            ['name' => 'Granit Osmani',    'email' => 'granit@goalhub.com',   'jersey' => 14, 'position' => 'SU', 'dob' => '1998-12-03'],
            ['name' => 'Blerim Halili',    'email' => 'blerim@goalhub.com',   'jersey' => 17, 'position' => 'SU', 'dob' => '2001-04-11'],
            ['name' => 'Shpend Muriqi',    'email' => 'shpend@goalhub.com',   'jersey' => 19, 'position' => 'ML', 'dob' => '1997-06-28'],
            ['name' => 'Arbër Sejdiu',     'email' => 'arber@goalhub.com',    'jersey' => 22, 'position' => 'SU', 'dob' => '2002-02-14'],
        ];

        $existingJerseys = $team->players()->pluck('jersey_number')->toArray();
        $existingEmails  = User::pluck('email')->toArray();
        $existingCount   = $team->players()->count();
        $toAdd           = max(0, 11 - $existingCount);
        $added           = 0;

        foreach ($needed as $p) {
            if ($added >= $toAdd) break;
            if (in_array($p['jersey'], $existingJerseys)) continue;
            if (in_array($p['email'], $existingEmails)) continue;

            $user = User::create([
                'name'     => $p['name'],
                'email'    => $p['email'],
                'password' => Hash::make('password'),
                'role'     => 'player',
            ]);

            Player::create([
                'user_id'       => $user->id,
                'team_id'       => $team->id,
                'jersey_number' => $p['jersey'],
                'position'      => $p['position'],
                'date_of_birth' => $p['dob'],
                'nationality'   => 'Kosovo',
                'health_status' => 'active',
            ]);

            $added++;
        }

        $this->command->info("Lojtarë të shtuar: {$added}");

        $allPlayers = $team->players()->with('user')->get();
        $this->command->info("Lojtarë gjithsej: {$allPlayers->count()}");

        // ── 2. PLOTËSO TË DHËNAT E LOJTARËVE ───────────────────────────

        $contractData = [
            1  => ['start' => '2023-07-01', 'end' => '2026-06-30', 'ffk' => 'FFK-2023-001'],
            2  => ['start' => '2022-07-01', 'end' => '2025-06-30', 'ffk' => 'FFK-2022-002'],
            3  => ['start' => '2024-01-01', 'end' => '2026-12-31', 'ffk' => 'FFK-2024-003'],
            4  => ['start' => '2021-07-01', 'end' => '2025-06-30', 'ffk' => 'FFK-2021-004'],
            5  => ['start' => '2023-01-01', 'end' => '2025-12-31', 'ffk' => 'FFK-2023-005'],
            6  => ['start' => '2024-07-01', 'end' => '2027-06-30', 'ffk' => 'FFK-2024-006'],
            7  => ['start' => '2022-07-01', 'end' => '2025-06-30', 'ffk' => 'FFK-2022-007'],
            8  => ['start' => '2023-07-01', 'end' => '2026-06-30', 'ffk' => 'FFK-2023-008'],
            9  => ['start' => '2020-07-01', 'end' => '2026-06-30', 'ffk' => 'FFK-2020-009'],
            10 => ['start' => '2024-01-01', 'end' => '2026-12-31', 'ffk' => 'FFK-2024-010'],
            11 => ['start' => '2023-07-01', 'end' => '2025-06-30', 'ffk' => 'FFK-2023-011'],
        ];

        $i = 1;
        foreach ($allPlayers as $player) {
            $cd = $contractData[$i] ?? ['start' => '2023-07-01', 'end' => '2026-06-30', 'ffk' => "FFK-2023-0{$i}"];
            $player->update([
                'contract_start' => $cd['start'],
                'contract_end'   => $cd['end'],
                'ffk_license'    => $cd['ffk'],
                'nationality'    => 'Kosovo',
                'health_status'  => 'active',
            ]);
            $i++;
        }

        $this->command->info('Të dhënat e lojtarëve u plotësuan.');

        // ── 3. NDESHJET ─────────────────────────────────────────────────

        $matchesData = [
            ['opponent' => 'FC Gjilani',    'competition' => 'Superliga e Kosovës', 'venue' => 'home', 'date' => '2025-09-14 16:00', 'gf' => 3, 'ga' => 1],
            ['opponent' => 'FC Ferizaj',    'competition' => 'Superliga e Kosovës', 'venue' => 'away', 'date' => '2025-09-21 17:00', 'gf' => 1, 'ga' => 1],
            ['opponent' => 'KF Drenica',    'competition' => 'Superliga e Kosovës', 'venue' => 'home', 'date' => '2025-09-28 16:00', 'gf' => 2, 'ga' => 0],
            ['opponent' => 'FC Llapi',      'competition' => 'Superliga e Kosovës', 'venue' => 'away', 'date' => '2025-10-05 15:00', 'gf' => 0, 'ga' => 2],
            ['opponent' => 'KF Vëllaznimi', 'competition' => 'Superliga e Kosovës', 'venue' => 'home', 'date' => '2025-10-19 16:00', 'gf' => 4, 'ga' => 1],
            ['opponent' => 'FC Drita',      'competition' => 'Kupa e Kosovës',      'venue' => 'away', 'date' => '2025-10-26 17:00', 'gf' => 2, 'ga' => 2],
            ['opponent' => 'KF Trepça',     'competition' => 'Superliga e Kosovës', 'venue' => 'home', 'date' => '2025-11-02 16:00', 'gf' => 1, 'ga' => 0],
            ['opponent' => 'FC Gjilani',    'competition' => 'Superliga e Kosovës', 'venue' => 'away', 'date' => '2025-11-09 15:00', 'gf' => 3, 'ga' => 2],
            ['opponent' => 'KF Drenica',    'competition' => 'Kupa e Kosovës',      'venue' => 'home', 'date' => '2025-11-16 16:00', 'gf' => 2, 'ga' => 1],
            ['opponent' => 'FC Ferizaj',    'competition' => 'Superliga e Kosovës', 'venue' => 'home', 'date' => '2025-11-23 16:00', 'gf' => 1, 'ga' => 3],
        ];

        foreach ($matchesData as $m) {
            GameMatch::firstOrCreate(
                ['team_id' => $team->id, 'opponent' => $m['opponent'], 'scheduled_at' => $m['date']],
                [
                    'competition'   => $m['competition'],
                    'venue'         => $m['venue'],
                    'goals_for'     => $m['gf'],
                    'goals_against' => $m['ga'],
                    'status'        => 'played',
                ]
            );
        }

        $allMatches = GameMatch::where('team_id', $team->id)->where('status', 'played')->get();
        $this->command->info("Ndeshje gjithsej: {$allMatches->count()}");

        // ── 4. STATISTIKAT E NDESHJEVE ───────────────────────────────────

        $statsAdded = 0;
        foreach ($allMatches as $match) {
            if (MatchPlayerStat::where('match_id', $match->id)->exists()) continue;

            foreach ($allPlayers as $player) {
                $pos = $player->position;
                MatchPlayerStat::create([
                    'match_id'       => $match->id,
                    'player_id'      => $player->id,
                    'goals'          => $pos === 'SU' ? rand(0, 2) : ($pos === 'ML' ? rand(0, 1) : 0),
                    'assists'        => $pos === 'ML' ? rand(0, 2) : ($pos === 'SU' ? rand(0, 1) : 0),
                    'minutes_played' => rand(60, 90),
                    'yellow_cards'   => rand(0, 4) === 0 ? 1 : 0,
                    'red_cards'      => 0,
                    'rating'         => round(rand(55, 90) / 10, 1),
                ]);
                $statsAdded++;
            }
        }
        $this->command->info("Statistika ndeshjesh të shtuara: {$statsAdded}");

        // ── 5. VLERËSIMET E TRAJNERIT (5 herë gjatë sezonit) ────────────

        if (!$trainer) {
            $this->command->warn('Trajneri nuk u gjet — vlerësimet u anuluan.');
        } else {
            $ratingDates = [
                '2025-09-20',
                '2025-10-18',
                '2025-11-15',
                '2025-12-13',
                '2026-01-17',
            ];

            // Vlerësime bazë sipas pozicionit + progres minimal gjatë sezonit
            $baseRatings = [
                'PO' => ['technique' => 7.0, 'physical' => 7.5, 'tactics' => 7.5, 'consistency' => 7.0, 'teamwork' => 8.0],
                'MB' => ['technique' => 6.5, 'physical' => 7.5, 'tactics' => 7.0, 'consistency' => 6.5, 'teamwork' => 7.5],
                'ML' => ['technique' => 7.5, 'physical' => 7.0, 'tactics' => 7.0, 'consistency' => 7.0, 'teamwork' => 7.5],
                'SU' => ['technique' => 8.0, 'physical' => 7.0, 'tactics' => 6.5, 'consistency' => 7.0, 'teamwork' => 7.0],
            ];

            $ratingsAdded = 0;
            foreach ($allPlayers as $player) {
                $base = $baseRatings[$player->position] ?? $baseRatings['ML'];

                foreach ($ratingDates as $idx => $date) {
                    if (PlayerRating::where('player_id', $player->id)
                        ->where('trainer_id', $trainer->id)
                        ->where('rated_at', $date)->exists()) continue;

                    // Progres gradual: +0.1 për çdo periudhë
                    $delta = $idx * 0.1;
                    PlayerRating::create([
                        'player_id'   => $player->id,
                        'trainer_id'  => $trainer->id,
                        'technique'   => min(10, round($base['technique']   + $delta + (rand(-5, 5) / 10), 1)),
                        'physical'    => min(10, round($base['physical']    + $delta + (rand(-5, 5) / 10), 1)),
                        'tactics'     => min(10, round($base['tactics']     + $delta + (rand(-5, 5) / 10), 1)),
                        'consistency' => min(10, round($base['consistency'] + $delta + (rand(-5, 5) / 10), 1)),
                        'teamwork'    => min(10, round($base['teamwork']    + $delta + (rand(-5, 5) / 10), 1)),
                        'comment'     => $idx === 4 ? 'Progres i mirë gjatë gjithë sezonit.' : null,
                        'rated_at'    => $date,
                    ]);
                    $ratingsAdded++;
                }
            }
            $this->command->info("Vlerësime të shtuara: {$ratingsAdded}");
        }

        // ── 6. KUOTAT MUJORE (shtator 2025 → qershor 2026) ─────────────

        $months = [
            ['month' => '2025-09-01', 'due' => '2025-09-10', 'status' => 'paid',     'paid_at' => '2025-09-08', 'method' => 'cash'],
            ['month' => '2025-10-01', 'due' => '2025-10-10', 'status' => 'paid',     'paid_at' => '2025-10-07', 'method' => 'bank_transfer'],
            ['month' => '2025-11-01', 'due' => '2025-11-10', 'status' => 'paid',     'paid_at' => '2025-11-12', 'method' => 'cash'],
            ['month' => '2025-12-01', 'due' => '2025-12-10', 'status' => 'delayed',  'paid_at' => null,         'method' => null],
            ['month' => '2026-01-01', 'due' => '2026-01-10', 'status' => 'critical', 'paid_at' => null,         'method' => null],
            ['month' => '2026-02-01', 'due' => '2026-02-10', 'status' => 'critical', 'paid_at' => null,         'method' => null],
            ['month' => '2026-03-01', 'due' => '2026-03-10', 'status' => 'delayed',  'paid_at' => null,         'method' => null],
            ['month' => '2026-04-01', 'due' => '2026-04-10', 'status' => 'paid',     'paid_at' => '2026-04-09', 'method' => 'card'],
            ['month' => '2026-05-01', 'due' => '2026-05-10', 'status' => 'unpaid',   'paid_at' => null,         'method' => null],
            ['month' => '2026-06-01', 'due' => '2026-06-10', 'status' => 'unpaid',   'paid_at' => null,         'method' => null],
        ];

        $feesAdded = 0;
        foreach ($allPlayers as $idx => $player) {
            // Çdo lojtar ka shumë pak të ndryshme: 40-60€
            $amount = [40, 45, 50, 50, 50, 55, 55, 60, 50, 50, 45][$idx] ?? 50;

            foreach ($months as $m) {
                if (MembershipFee::where('player_id', $player->id)
                    ->where('month', $m['month'])->exists()) continue;

                MembershipFee::create([
                    'player_id'      => $player->id,
                    'month'          => $m['month'],
                    'amount'         => $amount,
                    'due_date'       => $m['due'],
                    'status'         => $m['status'],
                    'paid_at'        => $m['paid_at'],
                    'payment_method' => $m['method'],
                    'invoice_number' => $m['method'] === 'cash' ? 'INV-' . strtoupper(substr($player->user->name ?? 'XX', 0, 2)) . '-' . date('Ymd', strtotime($m['month'])) : null,
                    'transaction_number' => $m['method'] === 'bank_transfer' ? 'TRN-' . rand(100000, 999999) : null,
                    'authorization_number' => $m['method'] === 'card' ? 'AUTH-' . rand(10000, 99999) : null,
                ]);
                $feesAdded++;
            }
        }
        $this->command->info("Kuota të shtuara: {$feesAdded}");

        $this->command->info('TeamATestSeeder përfundoi me sukses!');
    }
}
