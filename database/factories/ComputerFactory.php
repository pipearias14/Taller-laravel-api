<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Computer>
 */
class ComputerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'computer_brand' => fake()->company(), // Genera un nombre de compañía falso como "HP", "Dell", etc.
            'computer_model' => fake()->bothify('??-####'), // Genera un modelo falso como "AB-1234"
            'computer_price' => fake()->randomFloat(2, 800000, 5000000), // Precio decimal entre 800,000 y 5,000,000
            'computer_ram_size' => fake()->randomElement([8, 16, 32, 64]), // Elige un tamaño de RAM de la lista
            'computer_is_laptop' => fake()->boolean(), // Genera verdadero o falso
        ];
    }
}
