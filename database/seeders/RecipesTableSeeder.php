<?php

namespace Database\Seeders;

use App\Models\Recipe;
use Illuminate\Database\Seeder;

class RecipesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Recipe::create([
            'title' => 'Filete mignon con salsa de champiñones',
            'category' => 'Plato fuerte',
            'preparation_time' => 45,
            'chef_id' => 1,
        ]);

        Recipe::create([
            'title' => 'Sopa de cebolla',
            'category' => 'Entrada',
            'preparation_time' => 30,
            'chef_id' => 2,
        ]);

        Recipe::create([
            'title' => 'Tarta tatin',
            'category' => 'Postre',
            'preparation_time' => 50,
            'chef_id' => 2,
        ]);

        Recipe::create([
            'title' => 'Pizza margarita gourmet',
            'category' => 'Plato fuerte',
            'preparation_time' => 40,
            'chef_id' => 3,
        ]);
    }
}
