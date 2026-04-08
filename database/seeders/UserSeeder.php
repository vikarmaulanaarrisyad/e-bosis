<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil role
        $adminRole = Role::where('name', 'admin')->first();
        $bendaharaRole = Role::where('name', 'bendahara')->first();

        // ========================
        // ADMIN
        // ========================
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $admin->assignRole($adminRole);

        // ========================
        // BENDAHARA
        // ========================
        $bendahara = User::firstOrCreate(
            ['email' => 'bendahara@gmail.com'],
            [
                'name' => 'Bendahara',
                'username' => 'bendahara',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $bendahara->assignRole($bendaharaRole);
    }
}
