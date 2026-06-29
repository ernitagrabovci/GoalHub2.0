<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = config('positions.standard');
        $colors    = config('positions.colors');

        foreach ($positions as $code => $name) {
            Position::updateOrCreate(
                ['code' => $code],
                [
                    'name'  => $name,
                    'color' => $colors[$code] ?? null,
                ]
            );
        }
    }
}
