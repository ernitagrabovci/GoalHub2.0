<?php

namespace Database\Factories;

use App\Models\Player;
use Illuminate\Database\Eloquent\Factories\Factory;

class MembershipFeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'player_id' => Player::factory(),
            'month'     => now()->startOfMonth()->toDateString(),
            'amount'    => 30.00,
            'due_date'  => now()->addDays(15)->toDateString(),
            'status'    => 'unpaid',
        ];
    }
}
