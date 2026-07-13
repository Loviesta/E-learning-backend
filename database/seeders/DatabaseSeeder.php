<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Collection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bikin Akun Admin Penguji
        $admin = User::create([
            'name' => 'Admin Penguji',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Bikin Akun User Penguji
        $user = User::create([
            'name' => 'User Biasa',
            'email' => 'user@test.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // 3. Bikin Data Dummy untuk Koleksi
        Collection::create([
            'title' => 'Pengenalan HTML dan CSS Dasar',
            'file_path' => 'uploads/html_css_dasar.pdf',
            'description' => 'Materi dasar pemrograman web untuk pemula.',
            'uploaded_by' => $admin->id,
        ]);

        Collection::create([
            'title' => 'Panduan Install Laravel 11',
            'file_path' => 'uploads/install_laravel.pdf',
            'description' => 'Tutorial setup environment Laravel dari nol.',
            'uploaded_by' => $admin->id,
        ]);
    }
}