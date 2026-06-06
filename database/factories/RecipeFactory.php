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
            'Pepián de pollo',
            'Jocón de pollo',
            'Hilachas de res',
            'Caldo de res',
            'Tamal colorado',
            'Chuchitos',
            'Tostadas de guacamol',
            'Enchiladas guatemaltecas',
            'Rellenitos de plátano',
            'Atol de elote',
            'Arroz con leche',
            'Pollo en crema',
        ];

        return [
            'title' => $this->faker->randomElement($recipes),
            'category' => $this->faker->randomElement(['Entrada', 'Plato fuerte', 'Postre', 'Bebida', 'Sopa']),
            'preparation_time' => $this->faker->numberBetween(20, 120),
            'chef_id' => null, // Se asignará desde el seeder
        ];
    }
}
