<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PlayerNote extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, LogsActivity, InteractsWithMedia;

    protected static function booted(): void
    {
        static::deleting(function (self $note): void {
            // Business rule: soft-deleting a note must remove related files.
            $note->clearMediaCollection('adjuntos');
        });
    }

    protected $fillable = [
        'player_id',
        'author_id',
        'category_id',
        'content',
        'priority',
        'is_confidential',
        'author_ip',
    ];

    protected $casts = [
        'is_confidential' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    /**
     * Configure Spatie Activity Log behavior.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['content', 'priority', 'category_id', 'is_confidential'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => match ($eventName) {
                'created' => 'Nota creada',
                'updated' => 'Nota actualizada',
                'deleted' => 'Nota eliminada',
                default => "Nota {$eventName}",
            })
            ->useLogName('player_notes');
    }

    /**
     * Define las colecciones de medios permitidas.
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('adjuntos')
            ->acceptsMimeTypes([
                'image/jpeg',
                'image/png',
                'image/webp',
                'image/gif',
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'audio/mpeg',
                'audio/wav',
                'audio/ogg',
                'video/mp4',
                'video/quicktime',
            ]);
    }

    /**
     * Auto-generar miniaturas para imágenes.
     */
    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumbnail')
            ->width(200)
            ->height(200)
            ->performOnCollections('adjuntos')
            ->nonQueued();
    }

    // The player the note is written about
    public function player(): BelongsTo
    {
        return $this->belongsTo(User::class, 'player_id');
    }

    // The agent who wrote the note
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // The category of the note
    public function category(): BelongsTo
    {
        return $this->belongsTo(PlayerNoteCategory::class, 'category_id');
    }

    // Scope: only high priority or critical notes
    public function scopeUrgent(Builder $query): Builder
    {
        return $query->whereIn('priority', ['high', 'critical']);
    }

    // Cache version key used to invalidate paginated/filter caches per player
    public static function getCacheVersionKey(int $playerId): string
    {
        return "player_notes_{$playerId}_version";
    }

    // Scope: exclude confidential notes
    public function scopeNonConfidential(Builder $query): Builder
    {
        return $query->where('is_confidential', false);
    }

    /**
     * Get the priority label in Spanish.
     */
    public function getPriorityLabelAttribute(): string
    {
        return match ($this->priority) {
            'normal' => 'Normal',
            'high' => 'Alta',
            'critical' => 'Crítica',
            default => ucfirst($this->priority),
        };
    }

    /**
     * Get the priority CSS classes.
     */
    public function getPriorityColorAttribute(): string
    {
        return match ($this->priority) {
            'normal' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
            'high' => 'bg-amber-100 text-amber-700 border-amber-200',
            'critical' => 'bg-rose-100 text-rose-700 border-rose-200',
            default => 'bg-gray-100 text-gray-700 border-gray-200',
        };
    }
}
