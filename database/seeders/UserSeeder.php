<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Administrator Jurnal',
            'email' => 'admin@ejournal.com',
            'password' => Hash::make('password123'),
            'affiliation' => 'STKIP PGRI Pacitan',
            'role' => 'admin',
        ]);

        // 2. Akun Editor
        User::create([
            'name' => 'Editor In Chief',
            'email' => 'editor@ejournal.com',
            'password' => Hash::make('password123'),
            'affiliation' => 'SMKN 1 Pacitan',
            'role' => 'editor',
        ]);

        // 3. Akun Reviewer
        User::create([
            'name' => 'Dr. Reviewer Jurnal',
            'email' => 'reviewer@ejournal.com',
            'password' => Hash::make('password123'),
            'affiliation' => 'Universitas Negeri Jakarta',
            'role' => 'reviewer',
        ]);

        // 4. Akun Author
        User::create([
            'name' => 'Author Handal',
            'email' => 'author@ejournal.com',
            'password' => Hash::make('password123'),
            'affiliation' => 'Politeknik Negeri Malang',
            'role' => 'author',
        ]);
    }
}