<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $admin = Role::where('name', 'admin')->first();
        $bendahara = Role::where('name', 'bendahara')->first();

        // ADMIN = FULL ACCESS
        $admin->syncPermissions(Permission::all());

        // BENDAHARA = TERBATAS
        $bendahara->syncPermissions([
            'view kegiatan',

            'view belanja',
            'create belanja',
            'update belanja',

            'view transaksi',
            'create transaksi',
        ]);
    }
}
