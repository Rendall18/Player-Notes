<?php

namespace Tests\Feature\Services;

use App\Exceptions\UnauthorizedNoteActionException;
use App\Models\User;
use App\Services\PlayerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PlayerServiceAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::create(['name' => 'view player notes']);
    }

    /** @test */
    public function it_denies_player_search_without_view_permission(): void
    {
        $requester = User::factory()->create();

        /** @var PlayerService $service */
        $service = app(PlayerService::class);

        $this->expectException(UnauthorizedNoteActionException::class);

        $service->searchPlayers(
            requestingUserId: $requester->id,
            search: 'player',
            perPage: 10,
        );
    }

    /** @test */
    public function it_allows_player_search_with_view_permission_and_excludes_staff(): void
    {
        $requester = User::factory()->create();
        $requester->givePermissionTo('view player notes');

        $adminRole = Role::create(['name' => 'admin']);

        $staffUser = User::factory()->create([
            'name' => 'Player Admin',
            'email' => 'player.admin@casino.com',
        ]);
        $staffUser->assignRole($adminRole);

        User::factory()->create([
            'name' => 'Player Uno',
            'email' => 'player.uno@casino.com',
        ]);

        /** @var PlayerService $service */
        $service = app(PlayerService::class);
        $result = $service->searchPlayers(
            requestingUserId: $requester->id,
            search: 'player',
            perPage: 10,
        );

        $names = collect($result->items())->pluck('name')->all();

        $this->assertContains('Player Uno', $names);
        $this->assertNotContains('Player Admin', $names);
    }
}
