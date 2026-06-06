<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Chef;

class ChefsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Chef::create([
            'name' => 'Gordon Ramsay',
            'speciality' => 'Cocina Francesa',
        ]);

        Chef::create([
            'name' => 'Julia Child',
            'speciality' => 'Cocina Francesa Clásica',
        ]);

        Chef::create([
            'name' => 'Wolfgang Puck',
            'speciality' => 'Cocina Californiana Moderna',
        ]);
    }
}
