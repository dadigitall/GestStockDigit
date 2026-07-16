<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class SensitivePermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $sensitivePermissions = [
            'modify prices',
            'apply exceptional discount',
            'open cash register',
        ];

        $admin = Role::findByName('Admin');
        $admin->givePermissionTo($sensitivePermissions);

        $superAdmin = Role::findByName('Super Admin');
        $superAdmin->givePermissionTo($sensitivePermissions);

        $storeManager = Role::findByName('Store Manager');
        $storeManager->givePermissionTo($sensitivePermissions);
    }
}
