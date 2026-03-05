<?php

namespace Database\Seeders;

use App\Models\Staff;
use App\Models\StaffWhereabouts;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles first (this creates the super_admin role)
        $this->call(RolesSeeder::class);

        // Create an admin user with type='admin'
        $adminUser = User::factory()->create([
            'name' => 'System Administrator',
            'email' => 'admin@example.com',
            'type' => 'admin',
        ]);

        // Manually assign super_admin role (WithoutModelEvents prevents observer from firing)
        $superAdminRole = Role::where('name', 'super_admin')->first();
        if ($superAdminRole) {
            $adminUser->assignRole($superAdminRole);
        }

        // Create a test staff user (optional)
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        //     'type' => 'staff',
        // ]);

        // seed staff and staff whereabouts
        // Staff::factory(50)->create()->each(function ($staff) {
        //     StaffWhereabouts::factory(rand(1, 3))->create([
        //         'sw_staff_id' => $staff->id,
        //     ]);
        // });
    }
}
