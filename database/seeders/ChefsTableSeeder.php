<?php

namespace Database\Seeders;

use App\Models\Chef;
use Illuminate\Database\Seeder;

class ChefsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Chef::create([
            'name' => 'María López',
            'speciality' => 'Cocina guatemalteca',
        ]);

        Chef::create([
            'name' => 'Carlos Méndez',
            'speciality' => 'Repostería tradicional',
        ]);

        Chef::create([
            'name' => 'Ana Martínez',
            'speciality' => 'Cocina casera',
        ]);
    }
}
