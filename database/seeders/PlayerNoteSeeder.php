<?php

namespace Database\Seeders;

use App\Models\PlayerNote;
use App\Models\PlayerNoteCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class PlayerNoteSeeder extends Seeder
{
    public function run(): void
    {
        // Tomar usuarios existentes
        $players = User::where('email', 'like', 'player%')->get();
        $agents  = User::whereIn('email', [
            'admin@casino.com',
            'agent@casino.com',
            'supervisor@casino.com',
        ])->get();
        $categories = PlayerNoteCategory::all();

        foreach ($players as $player) {
            // 5 notas normales por jugador
            PlayerNote::factory()
                ->count(5)
                ->create([
                    'player_id'   => $player->id,
                    'author_id'   => $agents->random()->id,
                    'category_id' => $categories->random()->id,
                ]);

            // 2 notas confidenciales por jugador
            PlayerNote::factory()
                ->confidential()
                ->count(2)
                ->create([
                    'player_id'   => $player->id,
                    'author_id'   => $agents->random()->id,
                    'category_id' => $categories->random()->id,
                ]);

            // 1 nota crítica por jugador
            PlayerNote::factory()
                ->critical()
                ->create([
                    'player_id'   => $player->id,
                    'author_id'   => $agents->random()->id,
                    'category_id' => $categories->random()->id,
                ]);
        }
    }
}