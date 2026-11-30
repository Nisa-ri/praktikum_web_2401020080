<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'mahasiswa@example.test'],
            ['name' => 'Mahasiswa Praktikum', 'password' => Hash::make('LatihanWeb123!')]
        );
    }
}