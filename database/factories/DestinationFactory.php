<?php

namespace Database\Factories;

use App\Models\Destination;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Destination>
 */
class DestinationFactory extends Factory
{
    /**
     * Data dummy destinasi.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'location' => fake()->city().', '.fake()->state(),
            'ticket_price' => fake()->randomElement([0, 15000, 25000, 50000, 75000]),
        ];
    }
}
