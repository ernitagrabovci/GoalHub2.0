<?php

namespace Database\Factories;

use App\Models\Player;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class InjuryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'player_id'       => Player::factory(),
            'injury_type'     => $this->faker->randomElement(['Shqyer muskul', 'Thyerje kocke', 'Ndrydhje kyçi']),
            'occurred_during' => $this->faker->randomElement(['training', 'match', 'other']),
            'injury_date'     => now()->subDays(5)->toDateString(),
            'status'          => 'injured',
            'notify_admin'    => true,
        ];
    }
}
