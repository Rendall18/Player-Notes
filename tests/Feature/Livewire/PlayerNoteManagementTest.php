<?php

namespace Tests\Feature\Livewire;

use App\Livewire\PlayerNotes\NoteForm;
use App\Livewire\PlayerNotes\NoteList;
use App\Models\PlayerNote;
use App\Models\PlayerNoteCategory;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PlayerNoteManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $agent;
    private User $player;
    private PlayerNoteCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        // Setup permissions
        Permission::create(['name' => 'create player notes']);
        Permission::create(['name' => 'view player notes']);
        Permission::create(['name' => 'view player note audit']);
        Permission::create(['name' => 'view confidential player notes']);

        // Create users
        $this->agent = User::factory()->create();
        $this->agent->givePermissionTo(['create player notes', 'view player notes']);

        $this->player = User::factory()->create();
        $this->category = PlayerNoteCategory::factory()->create(['is_active' => true]);
    }

    /** @test */
    public function an_authorized_agent_can_create_a_note()
    {
        $this->actingAs($this->agent);

        Livewire::test(NoteForm::class, ['playerId' => $this->player->id])
            ->set('form.content', 'This is a test note for the player.')
            ->set('form.priority', 'high')
            ->set('form.categoryId', $this->category->id)
            ->call('saveNote')
            ->assertHasNoErrors()
            ->assertDispatched('noteAdded')
            ->assertDispatched('toast', message: 'Nota agregada correctamente.', type: 'success');

        $this->assertDatabaseHas('player_notes', [
            'player_id' => $this->player->id,
            'author_id' => $this->agent->id,
            'content' => 'This is a test note for the player.',
            'priority' => 'high',
        ]);
    }

    /** @test */
    public function a_note_requires_minimum_length_content()
    {
        $this->actingAs($this->agent);

        Livewire::test(NoteForm::class, ['playerId' => $this->player->id])
            ->set('form.content', 'ab') // Too short (min:3)
            ->call('saveNote')
            ->assertHasErrors(['form.content' => 'min']);

        $this->assertDatabaseEmpty('player_notes');
    }

    /** @test */
    public function a_view_only_agent_cannot_create_notes(): void
    {
        $viewerOnly = User::factory()->create();
        $viewerOnly->givePermissionTo('view player notes');
        $this->actingAs($viewerOnly);

        Livewire::test(NoteForm::class, ['playerId' => $this->player->id])
            ->assertSee('No tienes permisos para agregar notas.');

        $this->expectException(AuthorizationException::class);

        Livewire::test(NoteForm::class, ['playerId' => $this->player->id])
            ->set('form.content', 'Intento no permitido')
            ->call('saveNote');
    }

    /** @test */
    public function an_agent_cannot_edit_a_note_from_another_author()
    {
        $anotherAgent = User::factory()->create();
        $note = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $anotherAgent->id,
            'content' => 'Original content'
        ]);

        $this->actingAs($this->agent);

        Livewire::test(NoteList::class, ['playerId' => $this->player->id])
            ->call('startEdit', $note->id)
            ->assertDispatched('toast', message: 'No tienes permisos para editar esta nota.', type: 'error')
            ->assertSet('showEditModal', false);
    }

    /** @test */
    public function confidential_notes_are_only_visible_to_authorized_agents()
    {
        // 1. Create a confidential note
        PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->agent->id,
            'is_confidential' => true,
            'content' => 'Secret information'
        ]);

        // 2. Access as agent WITHOUT confidential permission
        $this->actingAs($this->agent); // Has 'view player notes' but NOT 'view confidential player notes'

        Livewire::test(NoteList::class, ['playerId' => $this->player->id])
            ->assertDontSee('Secret information');

        // 3. Grant permission and check again
        $this->agent->givePermissionTo('view confidential player notes');

        Livewire::test(NoteList::class, ['playerId' => $this->player->id])
            ->assertSee('Secret information');
    }
}
