<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@edubridge.com',
        ], [
            'name' => 'Admin EduBridge',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'referral_code' => null,
            'is_premium' => false,
            'premium_expires_at' => null,
            'email_verified_at' => now(),
        ]);

        User::updateOrCreate([
            'email' => 'siswa@edubridge.com',
        ], [
            'name' => 'Siswa EduBridge',
            'username' => 'siswa',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'referral_code' => null,
            'is_premium' => false,
            'premium_expires_at' => null,
            'email_verified_at' => now(),
        ]);

        User::updateOrCreate([
            'email' => 'pemateri@edubridge.com',
        ], [
            'name' => 'Pemateri EduBridge',
            'username' => 'pemateri',
            'password' => Hash::make('pemateri123'),
            'role' => 'pemateri',
            'referral_code' => 'EDUBRIDGE2026',
            'is_premium' => false,
            'premium_expires_at' => null,
            'email_verified_at' => now(),
        ]);
    }
}
