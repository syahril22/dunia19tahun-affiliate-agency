<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun administrator — password disimpan dalam bentuk Hash (bcrypt).
        User::updateOrCreate(
            ['email' => 'syahriladmin@dunia19tahun.com'],
            [
                'name' => 'Syahril Sobirin',
                'password' => Hash::make('12345678'),
            ]
        );
    }
}
