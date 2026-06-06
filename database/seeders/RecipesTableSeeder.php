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
            'title' => 'Pepián de pollo',
            'category' => 'Plato fuerte',
            'preparation_time' => 60,
            'chef_id' => 1,
        ]);

        Recipe::create([
            'title' => 'Jocón de pollo',
            'category' => 'Plato fuerte',
            'preparation_time' => 45,
            'chef_id' => 1,
        ]);

        Recipe::create([
            'title' => 'Rellenitos de plátano',
            'category' => 'Postre',
            'preparation_time' => 35,
            'chef_id' => 2,
        ]);

        Recipe::create([
            'title' => 'Caldo de res',
            'category' => 'Sopa',
            'preparation_time' => 90,
            'chef_id' => 3,
        ]);
    }
}
