<?php

namespace App\Observers;

use App\Enums\UserType;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        // Auto-assign super_admin role if user type is admin
        if ($user->type === UserType::Admin->value) {
            $superAdminRole = Role::firstOrCreate(
                ['name' => 'super_admin'],
                ['guard_name' => 'web']
            );
            $user->assignRole($superAdminRole);
        }
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        // If user type changed to admin, assign super_admin role
        if ($user->isDirty('type') && $user->type === UserType::Admin->value) {
            $superAdminRole = Role::firstOrCreate(
                ['name' => 'super_admin'],
                ['guard_name' => 'web']
            );
            $user->assignRole($superAdminRole);
        }

        // If user type changed away from admin, remove super_admin role
        if ($user->isDirty('type') && $user->getOriginal('type') === UserType::Admin->value) {
            $user->removeRole('super_admin');
        }
    }
}
