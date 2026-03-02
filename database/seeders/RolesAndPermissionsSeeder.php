<?php

namespace Database\Seeders;

use App\Support\PlayerNoteAcl;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos
        $permissions = PlayerNoteAcl::permissions();

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Rol: Admin → todos los permisos
        $admin = Role::firstOrCreate(['name' => PlayerNoteAcl::ROLE_ADMIN]);
        $admin->givePermissionTo($permissions);

        // Rol: Agente → permisos básicos
        $agent = Role::firstOrCreate(['name' => PlayerNoteAcl::ROLE_AGENT]);
        $agent->givePermissionTo([
            PlayerNoteAcl::PERMISSION_VIEW,
            PlayerNoteAcl::PERMISSION_VIEW_AUDIT,
            PlayerNoteAcl::PERMISSION_CREATE,
        ]);

        // Rol: Agente solo lectura → puede ver, no crear
        $agentViewer = Role::firstOrCreate(['name' => PlayerNoteAcl::ROLE_AGENT_VIEWER]);
        $agentViewer->givePermissionTo([
            PlayerNoteAcl::PERMISSION_VIEW,
        ]);

        // Rol: Supervisor → permisos básicos + confidenciales
        $supervisor = Role::firstOrCreate(['name' => PlayerNoteAcl::ROLE_SUPERVISOR]);
        $supervisor->givePermissionTo([
            PlayerNoteAcl::PERMISSION_VIEW,
            PlayerNoteAcl::PERMISSION_VIEW_AUDIT,
            PlayerNoteAcl::PERMISSION_CREATE,
            PlayerNoteAcl::PERMISSION_VIEW_CONFIDENTIAL,
            PlayerNoteAcl::PERMISSION_DELETE,
        ]);

        // Rol: Player → sin permisos de gestión de notas
        Role::firstOrCreate(['name' => PlayerNoteAcl::ROLE_PLAYER]);
    }
}
