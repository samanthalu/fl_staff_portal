<?php

namespace Database\Factories;

use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StaffWhereabouts>
 */
class StaffWhereaboutsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $dateFrom = $this->faker->dateTimeBetween('-6 months', '+2 months');
        $dateTo = $this->faker->dateTimeBetween($dateFrom, '+3 months');

        return [
            'sw_staff_id' => Staff::factory(),
            'sw_whereto' => $this->faker->city(),
            'sw_duration' => $this->faker->word(),
            'sw_date_from' => $dateFrom,
            'sw_date_to' => $dateTo,
            'sw_purpose' => $this->faker->sentence(),
        ];
    }
}
