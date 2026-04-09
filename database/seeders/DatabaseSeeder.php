<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat user admin
        User::factory()->create([
            'name' => 'Admin Brun Pedia',
            'email' => 'admin@bukupedia.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        // Buat user biasa
        User::factory()->create([
            'name' => 'Jon Doe',
            'email' => 'user@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);

        // Seed kategori dan buku
        $this->call([
            CategorySeeder::class,
            BookSeeder::class,
        ]);
    }
}
