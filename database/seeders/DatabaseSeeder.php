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
        // Creamos al usuario Administrador para poder entrar por primera vez
        \App\Models\User::factory()->create([
            'name' => 'Admin Usuario',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        // Creamos 15 usuarios más al azar para ver que la paginación funcione
        \App\Models\User::factory(15)->create([
            'role' => 'user',
        ]);
    }
}
