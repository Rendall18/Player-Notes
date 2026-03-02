<?php

namespace Tests\Feature\Livewire;

use App\Livewire\PlayerNotes\NoteAuditLog;
use App\Models\PlayerNote;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class NoteAuditLogAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $player;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::create(['name' => 'view player notes']);
        Permission::create(['name' => 'view player note audit']);
        Permission::create(['name' => 'view confidential player notes']);

        $this->player = User::factory()->create();
    }

    /** @test */
    public function it_rejects_users_without_audit_permission(): void
    {
        $viewer = User::factory()->create();
        $viewer->givePermissionTo('view player notes');
        $this->actingAs($viewer);

        $this->expectException(AuthorizationException::class);

        Livewire::test(NoteAuditLog::class, ['noteId' => 1]);
    }

    /** @test */
    public function it_rejects_users_without_confidential_permission_for_confidential_notes(): void
    {
        $author = User::factory()->create();
        $note = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $author->id,
            'is_confidential' => true,
        ]);

        $viewer = User::factory()->create();
        $viewer->givePermissionTo([
            'view player notes',
            'view player note audit',
        ]);

        $this->actingAs($viewer);

        Livewire::test(NoteAuditLog::class, ['noteId' => $note->id])
            ->call('open')
            ->assertSet('show', false)
            ->assertDispatched('toast', message: 'No tienes permisos para consultar esta auditoría.', type: 'error');
    }

    /** @test */
    public function it_allows_users_with_audit_permission_to_open_non_confidential_note_audit(): void
    {
        $author = User::factory()->create();
        $note = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $author->id,
            'is_confidential' => false,
        ]);

        $viewer = User::factory()->create();
        $viewer->givePermissionTo([
            'view player notes',
            'view player note audit',
        ]);

        $this->actingAs($viewer);

        Livewire::test(NoteAuditLog::class, ['noteId' => $note->id])
            ->call('open')
            ->assertSet('show', true)
            ->assertDispatched('note-audit-modal-open', noteId: $note->id);
    }

    /** @test */
    public function it_allows_users_with_required_permissions_to_open_audit_modal(): void
    {
        $author = User::factory()->create();
        $note = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $author->id,
        ]);

        $viewer = User::factory()->create();
        $viewer->givePermissionTo([
            'view player notes',
            'view player note audit',
            'view confidential player notes',
        ]);

        $this->actingAs($viewer);

        Livewire::test(NoteAuditLog::class, ['noteId' => $note->id])
            ->call('open')
            ->assertSet('show', true)
            ->assertDispatched('note-audit-modal-open', noteId: $note->id);
    }
}
