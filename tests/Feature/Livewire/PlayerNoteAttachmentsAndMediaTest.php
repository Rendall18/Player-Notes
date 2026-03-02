<?php

namespace Tests\Feature\Livewire;

use App\DTOs\UpdatePlayerNoteDTO;
use App\Livewire\PlayerNotes\NoteForm;
use App\Models\PlayerNote;
use App\Models\User;
use App\Services\PlayerNoteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PlayerNoteAttachmentsAndMediaTest extends TestCase
{
    use RefreshDatabase;

    private User $agent;
    private User $player;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::create(['name' => 'create player notes']);
        Permission::create(['name' => 'view player notes']);
        Permission::create(['name' => 'view confidential player notes']);
        Permission::create(['name' => 'delete player notes']);

        $this->agent = User::factory()->create();
        $this->agent->givePermissionTo([
            'create player notes',
            'view player notes',
            'view confidential player notes',
            'delete player notes',
        ]);

        $this->player = User::factory()->create();
    }

    /** @test */
    public function creating_a_note_with_attachments_records_audit_data_for_added_files(): void
    {
        Storage::fake('public');
        $this->actingAs($this->agent);

        $file = UploadedFile::fake()->createWithContent('comprobante.pdf', $this->fakePdfContent());

        Livewire::test(NoteForm::class, ['playerId' => $this->player->id])
            ->set('form.content', 'Nota con adjunto')
            ->set('attachments', [$file])
            ->call('saveNote')
            ->assertHasNoErrors();

        $note = PlayerNote::query()->latest('id')->firstOrFail();
        $media = $note->getFirstMedia('adjuntos');

        $this->assertNotNull($media);

        $activity = Activity::query()
            ->where('subject_type', PlayerNote::class)
            ->where('subject_id', $note->id)
            ->where('description', 'Adjuntos agregados')
            ->latest()
            ->first();

        $this->assertNotNull($activity);
        $this->assertSame($media->id, data_get($activity?->properties->toArray(), 'attachments_added.0.id'));
        $this->assertSame('comprobante.pdf', data_get($activity?->properties->toArray(), 'attachments_added.0.file_name'));
    }

    /** @test */
    public function media_endpoint_allows_access_based_on_confidential_permission(): void
    {
        Storage::fake('public');

        $confidentialNote = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->agent->id,
            'is_confidential' => true,
            'content' => 'Nota confidencial con adjunto',
        ]);

        $file = UploadedFile::fake()->createWithContent('informe.pdf', $this->fakePdfContent());
        $media = $confidentialNote
            ->addMedia($file->getRealPath())
            ->usingName('informe')
            ->usingFileName('informe.pdf')
            ->toMediaCollection('adjuntos');

        $viewer = User::factory()->create();
        $viewer->givePermissionTo('view player notes');

        $this->actingAs($viewer)
            ->get(route('player-notes.media.show', ['media' => $media->id]))
            ->assertForbidden();

        $authorizedViewer = User::factory()->create();
        $authorizedViewer->givePermissionTo([
            'view player notes',
            'view confidential player notes',
        ]);

        $this->actingAs($authorizedViewer)
            ->get(route('player-notes.media.show', ['media' => $media->id]))
            ->assertOk();
    }

    /** @test */
    public function deleting_attachments_records_audit_data_for_removed_files(): void
    {
        Storage::fake('public');

        $note = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->agent->id,
            'content' => 'Nota para borrar adjunto',
        ]);

        $file = UploadedFile::fake()->createWithContent('evidencia.pdf', $this->fakePdfContent());
        $media = $note
            ->addMedia($file->getRealPath())
            ->usingName('evidencia')
            ->usingFileName('evidencia.pdf')
            ->toMediaCollection('adjuntos');

        /** @var PlayerNoteService $service */
        $service = app(PlayerNoteService::class);
        $service->updateNote(
            UpdatePlayerNoteDTO::fromArray([
                'note_id' => $note->id,
                'content' => $note->content,
                'priority' => $note->priority,
                'category_id' => $note->category_id,
                'is_confidential' => $note->is_confidential,
            ]),
            $this->agent->id,
            [$media->id],
            []
        );

        $this->assertCount(0, $note->fresh()->getMedia('adjuntos'));

        $activity = Activity::query()
            ->where('subject_type', PlayerNote::class)
            ->where('subject_id', $note->id)
            ->where('description', 'Adjuntos eliminados')
            ->latest()
            ->first();

        $this->assertNotNull($activity);
        $this->assertSame('evidencia.pdf', data_get($activity?->properties->toArray(), 'attachments_deleted.0.file_name'));
    }

    /** @test */
    public function uploaded_file_names_are_sanitized_before_storage(): void
    {
        Storage::fake('public');
        $this->actingAs($this->agent);

        $file = UploadedFile::fake()->createWithContent('Mi Archivo ñá "Q1".PDF', $this->fakePdfContent());

        Livewire::test(NoteForm::class, ['playerId' => $this->player->id])
            ->set('form.content', 'Nota con nombre raro de archivo')
            ->set('attachments', [$file])
            ->call('saveNote')
            ->assertHasNoErrors();

        $note = PlayerNote::query()->latest('id')->firstOrFail();
        $media = $note->getFirstMedia('adjuntos');

        $this->assertNotNull($media);
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9._-]+$/', $media->file_name);
        $this->assertStringEndsWith('.pdf', strtolower($media->file_name));
        $this->assertStringNotContainsString(' ', $media->file_name);
        $this->assertStringNotContainsString('"', $media->file_name);
        $this->assertStringNotContainsString('/', $media->file_name);
        $this->assertStringNotContainsString('\\', $media->file_name);
    }

    /** @test */
    public function media_endpoint_returns_a_safe_content_disposition_header(): void
    {
        Storage::fake('public');
        $this->actingAs($this->agent);

        $file = UploadedFile::fake()->createWithContent('Análisis "Q1" 2026.pdf', $this->fakePdfContent());

        Livewire::test(NoteForm::class, ['playerId' => $this->player->id])
            ->set('form.content', 'Nota para validar header de descarga')
            ->set('attachments', [$file])
            ->call('saveNote')
            ->assertHasNoErrors();

        $note = PlayerNote::query()->latest('id')->firstOrFail();
        $media = $note->getFirstMedia('adjuntos');
        $this->assertNotNull($media);

        $response = $this->actingAs($this->agent)
            ->get(route('player-notes.media.show', ['media' => $media->id]));

        $response->assertOk();
        $disposition = (string) $response->headers->get('Content-Disposition');

        $this->assertStringStartsWith('inline;', $disposition);
        $this->assertStringContainsString('filename=', $disposition);
        $this->assertStringNotContainsString("\r", $disposition);
        $this->assertStringNotContainsString("\n", $disposition);
    }

    /** @test */
    public function soft_deleting_a_note_removes_related_attachments(): void
    {
        Storage::fake('public');

        $note = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->agent->id,
            'content' => 'Nota con adjunto para soft delete',
        ]);

        $file = UploadedFile::fake()->createWithContent('adjunto-eliminar.pdf', $this->fakePdfContent());
        $media = $note
            ->addMedia($file->getRealPath())
            ->usingName('adjunto eliminar')
            ->usingFileName('adjunto-eliminar.pdf')
            ->toMediaCollection('adjuntos');

        $this->assertDatabaseHas('media', ['id' => $media->id]);

        /** @var PlayerNoteService $service */
        $service = app(PlayerNoteService::class);
        $deleted = $service->deleteNote($note->id, $this->agent->id);

        $this->assertTrue($deleted);
        $this->assertSoftDeleted('player_notes', ['id' => $note->id]);
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    private function fakePdfContent(): string
    {
        return "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF";
    }
}
