<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Staff>
 */
class StaffFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $first = $this->faker->firstName();
        $last = $this->faker->lastName();

        return [
            'staff_title' => $this->faker->randomElement(['Mr', 'Mrs', 'Ms', 'Dr', 'Prof']),
            'staff_first_name' => $first,
            'staff_initials' => $this->faker->optional()->regexify('[A-Z]{1,3}'),
            'staff_last_name' => $last,
            'staff_position' => $this->faker->jobTitle(),
            'staff_emp_id' => $this->faker->optional()->bothify('EMP-####'),
            'staff_rank' => $this->faker->optional()->randomElement(['Junior', 'Senior', 'Lead', 'Principal']),
            'staff_status' => $this->faker->optional()->randomElement(['active', 'inactive', 'on_leave']),
            'staff_phone' => $this->faker->phoneNumber(),
            'staff_email' => $this->faker->safeEmail(),
            'staff_photo' => $this->faker->optional()->imageUrl(300, 300),
            'staff_profile' => $this->faker->optional()->paragraph(),
            'staff_cv' => $this->faker->optional()->url(),
            'staff_has_attachments' => $this->faker->randomElement(['yes', 'no']),
            'staff_qualifications' => $this->faker->sentence(8),
            'staff_reg_complete' => $this->faker->optional()->randomElement(['yes', 'no']),
            'user_id' => User::factory(),
            'created_by' => User::factory(),
            'updated_by' => User::factory(),
        ];
    }
}
