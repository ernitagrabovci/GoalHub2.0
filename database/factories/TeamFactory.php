<?php

namespace Database\Factories;

use App\Models\Club;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'club_id'   => Club::factory(),
            'name'      => $this->faker->randomElement(['Ekipi i Parë', 'U21', 'U17', 'U15', 'U13']),
            'color_hex' => $this->faker->hexColor(),
            'season'    => now()->year . '/' . (now()->year + 1),
        ];
    }
}
