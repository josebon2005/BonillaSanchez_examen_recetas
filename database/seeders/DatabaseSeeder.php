<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Chef;
use App\Models\Recipe;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Crear 10 chefs
        $chefs = Chef::factory(10)->create();

        // Crear 30 recetas (3 por chef)
        foreach ($chefs as $chef) {
            Recipe::factory(3)->create([
                'chef_id' => $chef->id,
            ]);
        }
    }
}
