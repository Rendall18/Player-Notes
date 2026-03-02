<?php

namespace Database\Seeders;

use App\Support\PlayerNoteAcl;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Correr roles y permisos primero
        $this->call(RolesAndPermissionsSeeder::class);
        $this->call(PlayerNoteCategorySeeder::class);

        // Crear usuarios con roles definidos
        $admin = User::firstOrCreate(
            ['email' => 'admin@casino.com'],
            [
                'name'     => 'Admin Casino',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole(PlayerNoteAcl::ROLE_ADMIN);

        $agent = User::firstOrCreate(
            ['email' => 'agent@casino.com'],
            [
                'name'     => 'Agente Soporte',
                'password' => Hash::make('password'),
            ]
        );
        $agent->assignRole(PlayerNoteAcl::ROLE_AGENT);

        $agentViewer = User::firstOrCreate(
            ['email' => 'agent.viewer@casino.com'],
            [
                'name' => 'Agente Solo Lectura',
                'password' => Hash::make('password'),
            ]
        );
        $agentViewer->assignRole(PlayerNoteAcl::ROLE_AGENT_VIEWER);

        $supervisor = User::firstOrCreate(
            ['email' => 'supervisor@casino.com'],
            [
                'name'     => 'Supervisor',
                'password' => Hash::make('password'),
            ]
        );
        $supervisor->assignRole(PlayerNoteAcl::ROLE_SUPERVISOR);

        // Crear 10 jugadores de prueba con emails únicos garantizados
        foreach (range(1, 10) as $index) {
            $player = User::firstOrCreate(
                ['email' => "player{$index}@casino.com"],
                [
                    'name'     => "Jugador {$index}",
                    'password' => Hash::make('password'),
                ]
            );

            $player->assignRole(PlayerNoteAcl::ROLE_PLAYER);
        }

        // Crear notas de prueba
        $this->call(PlayerNoteSeeder::class);
    }
}
