<?php

namespace Database\Factories;

use App\Models\Recipe;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recipe>
 */
class RecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $recipes = [
            'Arroz con pollo',
            'Enchiladas verdes',
            'Tacos de carne asada',
            'Sopa de tortilla',
            'Pasta con salsa de tomate',
            'Pollo en salsa',
            'Pescado al ajillo',
            'Lasaña de verduras',
            'Tamalitos de elote',
            'Flan de vainilla',
            'Pastel de tres leches',
            'Ensalada fresca',
        ];

        return [
            'title' => $this->faker->randomElement($recipes),
            'category' => $this->faker->randomElement(['Entrada', 'Plato fuerte', 'Postre', 'Bebida', 'Sopa']),
            'preparation_time' => $this->faker->numberBetween(10, 120),
            'chef_id' => null, // Se asignará desde el seeder
        ];
    }
}
