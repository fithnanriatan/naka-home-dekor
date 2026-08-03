<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin NAKA HOME DEKOR',
                'email' => 'admin@nakahomedekor.test',
                'phone' => null,
                'password' => Hash::make('password123'), // ganti setelah login pertama kali
                'role' => User::ROLE_ADMIN,
            ]
        );
    }
}
