<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Staff;
use App\Models\StaffWhereabouts;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // seed staff and staff whereabouts
        Staff::factory(50)->create()->each(function ($staff) {
            StaffWhereabouts::factory(rand(1, 3))->create([
                'sw_staff_id' => $staff->id,
            ]);
        });
    }
}
