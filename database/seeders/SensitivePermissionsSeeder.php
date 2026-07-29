<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class SensitivePermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $sensitivePermissions = [
            'modifier prix',
            'appliquer remise exceptionnelle',
            'ouvrir caisse',
        ];

        $admin = Role::findByName('Administrateur');
        $admin->givePermissionTo($sensitivePermissions);

        $superAdmin = Role::findByName('Super Administrateur');
        $superAdmin->givePermissionTo($sensitivePermissions);

        $storeManager = Role::findByName('Responsable Magasin');
        $storeManager->givePermissionTo($sensitivePermissions);
    }
}
