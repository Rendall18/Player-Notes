<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory; 

class PlayerNoteCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'color',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relación: una categoría tiene muchas notas
    public function playerNotes(): HasMany
    {
        return $this->hasMany(PlayerNote::class, 'category_id');
    }

    // Scope: solo categorías activas
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}