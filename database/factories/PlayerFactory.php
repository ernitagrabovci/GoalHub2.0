<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlayerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'        => User::factory(['role' => 'player']),
            'team_id'        => Team::factory(),
            'jersey_number'  => $this->faker->numberBetween(1, 99),
            'position'       => $this->faker->randomElement(['PO', 'MB', 'ML', 'SU']),
            'date_of_birth'  => $this->faker->dateTimeBetween('-30 years', '-16 years')->format('Y-m-d'),
            'nationality'    => 'Kosovo',
            'health_status'  => 'active',
        ];
    }
}
