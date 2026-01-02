<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'ContohAdmin2',
            'email' => 'Contohadmin2@example.com',
            'role' => 'admin',
            'password' => 'admin123', // TANPA bcrypt jika model sudah 'hashed'
        ]);
    }
}
