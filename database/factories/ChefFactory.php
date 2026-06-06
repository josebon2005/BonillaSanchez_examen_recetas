<?php

namespace Database\Factories;

use App\Models\Chef;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Chef>
 */
class ChefFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $names = [
            'María López',
            'Carlos Méndez',
            'Ana Martínez',
            'José Ramírez',
            'Sofía Hernández',
            'Luis Morales',
            'Claudia Pérez',
            'Fernando García',
            'Gabriela Castillo',
            'Diego Fuentes',
        ];

        $specialities = [
            'Cocina guatemalteca',
            'Cocina casera',
            'Repostería tradicional',
            'Comida típica',
            'Panadería artesanal',
            'Cocina vegetariana',
            'Mariscos',
            'Parrilladas',
            'Sopas y caldos',
            'Antojitos',
        ];

        return [
            'name' => $this->faker->randomElement($names),
            'speciality' => $this->faker->randomElement($specialities),
        ];
    }
}
