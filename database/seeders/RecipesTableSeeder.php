<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Recipe;

class RecipesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Recipe::create([
            'title' => 'Filete Mignon con Salsa de Champiñones',
            'category' => 'Plato Fuerte',
            'preparation_time' => 45,
            'chef_id' => 1,
        ]);

        Recipe::create([
            'title' => 'Sopa a la Cebolla',
            'category' => 'Entrada',
            'preparation_time' => 30,
            'chef_id' => 2,
        ]);

        Recipe::create([
            'title' => 'Tarta Tatin',
            'category' => 'Postre',
            'preparation_time' => 50,
            'chef_id' => 2,
        ]);

        Recipe::create([
            'title' => 'Pizza Margherita Gourmet',
            'category' => 'Plato Fuerte',
            'preparation_time' => 40,
            'chef_id' => 3,
        ]);
    }
}
