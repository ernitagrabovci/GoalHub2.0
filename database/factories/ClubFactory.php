<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClubFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'         => 'FC ' . $this->faker->city(),
            'address'      => $this->faker->address(),
            'phone'        => $this->faker->phoneNumber(),
            'email'        => $this->faker->companyEmail(),
            'founded_year' => $this->faker->numberBetween(1920, 2010),
        ];
    }
}
