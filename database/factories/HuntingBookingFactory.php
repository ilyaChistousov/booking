<?php

namespace Database\Factories;

use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HuntingBooking>
 */
class HuntingBookingFactory extends Factory
{

    public function definition(): array
    {
        return [
            'tour_name' => $this->faker->name(),
            'date' => $this->faker->date(),
            'participants_count' => $this->faker->numberBetween(1, 10),
            'hunter_name' => $this->faker->name(),
            'guide_id' => Guide::factory(),
        ];
    }
}
