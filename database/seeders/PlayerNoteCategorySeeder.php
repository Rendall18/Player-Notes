<?php

namespace Database\Seeders;

use App\Models\PlayerNoteCategory;
use Illuminate\Database\Seeder;

class PlayerNoteCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Soporte',   'color' => 'blue',   'is_active' => true],
            ['name' => 'Fraude',    'color' => 'red',    'is_active' => true],
            ['name' => 'VIP',       'color' => 'yellow', 'is_active' => true],
            ['name' => 'Exclusión', 'color' => 'purple', 'is_active' => true],
            ['name' => 'Depósito',  'color' => 'green',  'is_active' => true],
        ];

        foreach ($categories as $category) {
            PlayerNoteCategory::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}