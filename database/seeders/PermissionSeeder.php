<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Pendapatan
            'view pendapatan',
            'create pendapatan',
            'update pendapatan',
            'delete pendapatan',

            // Kegiatan
            'view kegiatan',
            'create kegiatan',
            'update kegiatan',
            'delete kegiatan',

            // Belanja
            'view belanja',
            'create belanja',
            'update belanja',
            'delete belanja',

            // Transaksi
            'view transaksi',
            'create transaksi',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}
