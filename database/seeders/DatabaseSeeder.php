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
        // Create Admin User
        User::create([
            'name' => 'Admin RakBuku',
            'email' => 'admin@rakbuku.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'phone' => '08123456789',
            'address' => 'Jalan Perpustakaan No. 123, Jakarta',
        ]);

        // Create Regular Users
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'phone' => '08234567890',
            'address' => 'Jalan Sudirman No. 456, Jakarta',
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'phone' => '08345678901',
            'address' => 'Jalan Gatot Subroto No. 789, Jakarta',
        ]);

        // Run seeders
        $this->call([
            CategorySeeder::class,
            BookSeeder::class,
        ]);
    }
}
