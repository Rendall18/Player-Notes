<?php

namespace Tests\Feature\Livewire;

use App\Livewire\PlayerNotes\PlayerSearch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PlayerSearchTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_lists_only_non_staff_users_as_players(): void
    {
        Permission::create(['name' => 'view player notes']);

        $viewer = User::factory()->create();
        $viewer->givePermissionTo('view player notes');
        $this->actingAs($viewer);

        $adminRole = Role::create(['name' => 'admin']);
        $agentRole = Role::create(['name' => 'agent']);
        $supervisorRole = Role::create(['name' => 'supervisor']);
        $playerRole = Role::create(['name' => 'player']);

        $admin = User::factory()->create(['name' => 'Admin Test', 'email' => 'admin.test@casino.com']);
        $admin->assignRole($adminRole);

        $agent = User::factory()->create(['name' => 'Agent Test', 'email' => 'agent.test@casino.com']);
        $agent->assignRole($agentRole);

        $supervisor = User::factory()->create(['name' => 'Supervisor Test', 'email' => 'supervisor.test@casino.com']);
        $supervisor->assignRole($supervisorRole);

        $playerWithRole = User::factory()->create(['name' => 'Player Role', 'email' => 'player.role@casino.com']);
        $playerWithRole->assignRole($playerRole);

        $playerWithoutRole = User::factory()->create(['name' => 'Player No Role', 'email' => 'player.norole@casino.com']);

        Livewire::test(PlayerSearch::class)
            ->set('search', 'player')
            ->assertSee('Player Role')
            ->assertSee('Player No Role')
            ->assertDontSee('Admin Test')
            ->assertDontSee('Agent Test')
            ->assertDontSee('Supervisor Test');
    }
}
