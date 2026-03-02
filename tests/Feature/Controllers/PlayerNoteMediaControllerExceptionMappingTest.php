<?php

namespace Tests\Feature\Controllers;

use App\Exceptions\PlayerNoteMediaNotFoundException;
use App\Exceptions\UnauthorizedNoteActionException;
use App\Models\PlayerNote;
use App\Models\User;
use App\Services\PlayerNoteMediaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PlayerNoteMediaControllerExceptionMappingTest extends TestCase
{
    use RefreshDatabase;

    private User $viewer;
    private User $player;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::create(['name' => 'view player notes']);

        $this->viewer = User::factory()->create();
        $this->viewer->givePermissionTo('view player notes');

        $this->player = User::factory()->create();
    }

    /** @test */
    public function it_returns_forbidden_when_domain_authorization_exception_is_thrown(): void
    {
        Storage::fake('public');
        $media = $this->createNoteMedia();

        $this->mock(PlayerNoteMediaService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('resolveInlineMedia')
                ->once()
                ->andThrow(new UnauthorizedNoteActionException('ver adjuntos'));
        });

        $this->actingAs($this->viewer)
            ->get(route('player-notes.media.show', ['media' => $media->id]))
            ->assertForbidden();
    }

    /** @test */
    public function it_returns_not_found_when_domain_not_found_exception_is_thrown(): void
    {
        Storage::fake('public');
        $media = $this->createNoteMedia();

        $this->mock(PlayerNoteMediaService::class, function (MockInterface $mock) use ($media): void {
            $mock->shouldReceive('resolveInlineMedia')
                ->once()
                ->andThrow(new PlayerNoteMediaNotFoundException($media->id));
        });

        $this->actingAs($this->viewer)
            ->get(route('player-notes.media.show', ['media' => $media->id]))
            ->assertNotFound();
    }

    private function createNoteMedia(): Media
    {
        $note = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->viewer->id,
            'content' => 'Nota con adjunto para pruebas de excepción',
        ]);

        $file = UploadedFile::fake()->createWithContent('prueba.pdf', $this->fakePdfContent());

        return $note
            ->addMedia($file->getRealPath())
            ->usingName('prueba')
            ->usingFileName('prueba.pdf')
            ->toMediaCollection('adjuntos');
    }

    private function fakePdfContent(): string
    {
        return "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF";
    }
}
