<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\Team;
use Illuminate\Database\Seeder;

class ClubSeeder extends Seeder
{
    public function run(): void
    {
        $club = Club::create([
            'name'         => 'FC Prishtina',
            'address'      => 'Prishtinë, Kosovë',
            'phone'        => '+383 44 000 000',
            'email'        => 'info@fcprishtina.com',
            'founded_year' => 1922,
        ]);

        $teams = [
            ['name' => 'Ekipi i Parë', 'color_hex' => '#1a9e5c', 'season' => '2024/2025'],
            ['name' => 'U21',          'color_hex' => '#185fa5', 'season' => '2024/2025'],
            ['name' => 'U17',          'color_hex' => '#ba7517', 'season' => '2024/2025'],
            ['name' => 'U15',          'color_hex' => '#993556', 'season' => '2024/2025'],
            ['name' => 'U13',          'color_hex' => '#534ab7', 'season' => '2024/2025'],
        ];

        foreach ($teams as $team) {
            $club->teams()->create($team);
        }
    }
}
