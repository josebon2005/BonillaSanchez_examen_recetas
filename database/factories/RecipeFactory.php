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
        $wordCount = $this->faker->numberBetween(3, 5);
        $words = [];
        for ($i = 0; $i < $wordCount; $i++) {
            $words[] = $this->faker->word();
        }

        return [
            'title' => ucfirst(implode(' ', $words)),
            'category' => $this->faker->randomElement(['entrada', 'plato fuerte', 'postre', 'bebida', 'sopa']),
            'preparation_time' => $this->faker->numberBetween(10, 120),
            'chef_id' => null, // Se asignará desde el seeder
        ];
    }
}
