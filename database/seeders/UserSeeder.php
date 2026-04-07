<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\MembershipFee;
use App\Models\Player;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $firstTeam = Team::where('name', 'Ekipi i Parë')->first();

        // Administrator
        User::create([
            'name'     => 'Admin GoalHub',
            'email'    => 'admin@goalhub.com',
            'password' => Hash::make('password'),
            'role'     => 'administrator',
        ]);

        // Trainer
        $trainerUser = User::create([
            'name'     => 'Rexhep Hyseni',
            'email'    => 'trainer@goalhub.com',
            'password' => Hash::make('password'),
            'role'     => 'trainer',
        ]);
        $firstTeam->update(['trainer_id' => $trainerUser->id]);

        // Players
        $players = [
            ['name' => 'Ardit Llapashtica', 'email' => 'ardit@goalhub.com',   'jersey' => 9,  'position' => 'SU'],
            ['name' => 'Mergim Berisha',     'email' => 'mergim@goalhub.com',  'jersey' => 8,  'position' => 'ML'],
            ['name' => 'Dren Hyseni',        'email' => 'dren@goalhub.com',    'jersey' => 5,  'position' => 'MB'],
            ['name' => 'Agon Gashi',         'email' => 'agon@goalhub.com',    'jersey' => 7,  'position' => 'ML'],
        ];

        $playerModels = [];
        foreach ($players as $p) {
            $user = User::create([
                'name'     => $p['name'],
                'email'    => $p['email'],
                'password' => Hash::make('password'),
                'role'     => 'player',
            ]);
            $playerModels[$p['name']] = Player::create([
                'user_id'       => $user->id,
                'team_id'       => $firstTeam->id,
                'jersey_number' => $p['jersey'],
                'position'      => $p['position'],
                'date_of_birth' => '2000-01-01',
                'nationality'   => 'Kosovo',
            ]);
        }

        // Create sample fees for each player
        foreach ($playerModels as $player) {
            MembershipFee::create([
                'player_id' => $player->id,
                'month'     => '2025-03-01',
                'amount'    => 50.00,
                'due_date'  => '2025-03-31',
                'status'    => 'unpaid',
            ]);
        }

        // Parent
        $parentUser = User::create([
            'name'     => 'Besnik Gashi',
            'email'    => 'parent@goalhub.com',
            'password' => Hash::make('password'),
            'role'     => 'parent',
        ]);
        $agonPlayer = $playerModels['Agon Gashi'];
        $parentUser->children()->attach($agonPlayer->id);

        // Financier
        User::create([
            'name'     => 'Faton Krasniqi',
            'email'    => 'finance@goalhub.com',
            'password' => Hash::make('password'),
            'role'     => 'financier',
        ]);
    }
}
