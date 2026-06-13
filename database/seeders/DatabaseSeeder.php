<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Fix #5: usar firstOrCreate para evitar Duplicate entry en segundo uso
        User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name'     => 'Admin',
                'password' => bcrypt('123456'),
                'role'     => 'admin',
            ]
        );
    }
}