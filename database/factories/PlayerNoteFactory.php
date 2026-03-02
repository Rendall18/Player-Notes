<?php

namespace Database\Factories;

use App\Models\PlayerNoteCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlayerNoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'player_id'      => User::factory(),
            'author_id'      => User::factory(),
            'category_id'    => PlayerNoteCategory::factory(),
            'content'        => $this->faker->paragraph(),
            'priority'       => $this->faker->randomElement(['normal', 'high', 'critical']),
            'is_confidential' => false,
            'author_ip'      => $this->faker->ipv4(),
        ];
    }

    // Estado: nota de alta prioridad
    public function highPriority(): static
    {
        return $this->state(fn(array $attributes) => [
            'priority' => 'high',
        ]);
    }

    // Estado: nota crítica
    public function critical(): static
    {
        return $this->state(fn(array $attributes) => [
            'priority' => 'critical',
        ]);
    }

    // Estado: nota confidencial
    public function confidential(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_confidential' => true,
        ]);
    }
}