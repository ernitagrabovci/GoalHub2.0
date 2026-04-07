<?php
namespace Database\Seeders;

use App\Models\Competition;
use Illuminate\Database\Seeder;

class CompetitionSeeder extends Seeder
{
    public function run(): void
    {
        $competitions = [
            ['name' => 'Superliga e Kosovës',   'type' => 'league'],
            ['name' => 'Kupa e Kosovës',         'type' => 'cup'],
            ['name' => 'Liga e Dytë e Kosovës',  'type' => 'league'],
            ['name' => 'Ndeshje Miqësore',       'type' => 'friendly'],
        ];

        foreach ($competitions as $c) {
            Competition::firstOrCreate(['name' => $c['name']], $c);
        }
    }
}
