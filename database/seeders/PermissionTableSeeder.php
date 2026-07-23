<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'lead-list',
            'lead-create',
            'lead-edit',
            'lead-delete',
            'order-list',
            'order-create',
            'order-edit',
            'order-delete',
            'client-list',
            'client-create',
            'client-edit',
            'client-delete',
            'user-list',
            'user-create',
            'user-edit',
            'user-delete',
            'role-list',
            'role-create',
            'role-edit',
            'role-delete',
        ];

        foreach ($permissions as $permission) {
      
            $existingPermission = Permission::where('name', $permission)->where('guard_name', 'web')->first();


            if (!$existingPermission) {
                Permission::create(['name' => $permission, 'guard_name' => 'web']);
            }
        }
    }
}
