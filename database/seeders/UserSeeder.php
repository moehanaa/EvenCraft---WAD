<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Admin Utama (Alwan Rifky Muhana)
        User::updateOrCreate(
            ['email' => 'alwanmhn21@gmail.com'],
            [
                'name' => 'Alwan Rifky Muhana',
                'password' => Hash::make('AlwanMuhan21'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // 2. Akun Admin Praktikum
        User::updateOrCreate(
            ['email' => 'admin@eventcraft.com'],
            [
                'name' => 'Admin EventCraft',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // 3. Akun Staff / Petugas (Role Ke-2)
        User::updateOrCreate(
            ['email' => 'staff@eventcraft.com'],
            [
                'name' => 'Petugas Tiket EventCraft',
                'password' => Hash::make('staff123'),
                'role' => 'staff',
                'email_verified_at' => now(),
            ]
        );
    }
}
