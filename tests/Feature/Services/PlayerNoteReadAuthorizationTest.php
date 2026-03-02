<?php

namespace Tests\Feature\Services;

use App\Exceptions\UnauthorizedNoteActionException;
use App\Models\PlayerNote;
use App\Models\User;
use App\Services\PlayerNoteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PlayerNoteReadAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $player;
    private User $author;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::create(['name' => 'view player notes']);
        Permission::create(['name' => 'view confidential player notes']);

        $this->player = User::factory()->create();
        $this->author = User::factory()->create();
    }

    /** @test */
    public function it_denies_reading_notes_when_user_has_no_view_permission(): void
    {
        $requester = User::factory()->create();

        /** @var PlayerNoteService $service */
        $service = app(PlayerNoteService::class);

        $this->expectException(UnauthorizedNoteActionException::class);

        $service->getNotes(
            playerId: $this->player->id,
            requestingUserId: $requester->id,
        );
    }

    /** @test */
    public function it_excludes_confidential_notes_without_confidential_permission(): void
    {
        $requester = User::factory()->create();
        $requester->givePermissionTo('view player notes');

        $publicNote = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->author->id,
            'is_confidential' => false,
            'content' => 'Visible note',
        ]);

        $confidentialNote = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->author->id,
            'is_confidential' => true,
            'content' => 'Hidden note',
        ]);

        /** @var PlayerNoteService $service */
        $service = app(PlayerNoteService::class);
        $result = $service->getNotes(
            playerId: $this->player->id,
            requestingUserId: $requester->id,
        );

        $ids = collect($result->items())->pluck('id')->all();

        $this->assertContains($publicNote->id, $ids);
        $this->assertNotContains($confidentialNote->id, $ids);
    }

    /** @test */
    public function it_includes_confidential_notes_when_user_has_confidential_permission(): void
    {
        $requester = User::factory()->create();
        $requester->givePermissionTo([
            'view player notes',
            'view confidential player notes',
        ]);

        $publicNote = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->author->id,
            'is_confidential' => false,
            'content' => 'Visible note',
        ]);

        $confidentialNote = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->author->id,
            'is_confidential' => true,
            'content' => 'Visible confidential note',
        ]);

        /** @var PlayerNoteService $service */
        $service = app(PlayerNoteService::class);
        $result = $service->getNotes(
            playerId: $this->player->id,
            requestingUserId: $requester->id,
        );

        $ids = collect($result->items())->pluck('id')->all();

        $this->assertContains($publicNote->id, $ids);
        $this->assertContains($confidentialNote->id, $ids);
    }
}
