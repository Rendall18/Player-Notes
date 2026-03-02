<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PlayerNoteCategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'      => $this->faker->randomElement([
                'Soporte', 'Fraude', 'VIP', 'Exclusión', 'Depósito'
            ]),
            'color'     => $this->faker->randomElement([
                'blue', 'red', 'yellow', 'purple', 'green'
            ]),
            'is_active' => true,
        ];
    }

    // Estado: categoría inactiva
    public function inactive(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_active' => false,
        ]);
    }
}