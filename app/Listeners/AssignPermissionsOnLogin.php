<?php
// App\Listeners\AssignPermissionsOnLogin.php

namespace App\Listeners;

use App\Events\UserAuthenticated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Spatie\Permission\Models\Role;

class AssignPermissionsOnLogin implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(UserAuthenticated $event)
    {
        $user = $event->user;

        // Assuming the role_id is stored in the users table
        $roleId = $user->role_id;

        // Get permissions based on the role
        $role = Role::find($roleId);
        $permissions = $role->permissions;

        // Assign permissions to the user
        $user->givePermissionTo($permissions);
    }
}
