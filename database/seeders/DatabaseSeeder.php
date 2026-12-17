<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@test.com',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);
        User::create([
            'name' => 'Peminjam',
            'email' => 'peminjam@test.com',
            'password' => Hash::make('password'),
            'role' => 'peminjam',
        ]);
    }
}