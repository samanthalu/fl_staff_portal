<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create the super_admin role if it doesn't exist
        Role::firstOrCreate(
            ['name' => 'super_admin'],
            ['guard_name' => 'web']
        );

        // You can add more roles here as needed
        // Role::firstOrCreate(
        //     ['name' => 'editor'],
        //     ['guard_name' => 'web']
        // );
    }
}
