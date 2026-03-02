<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Rule;
use Livewire\Form;

abstract class BasePlayerNoteForm extends Form
{
    #[Rule('required|string|min:3|max:1000', as: 'nota')]
    public string $content = '';

    #[Rule('required|in:normal,high,critical', as: 'prioridad')]
    public string $priority = 'normal';

    #[Rule('nullable|exists:player_note_categories,id', as: 'categoría')]
    public ?int $categoryId = null;

    public bool $isConfidential = false;

    protected function messages(): array
    {
        return [
            'content.required' => 'La nota no puede estar vacía.',
            'content.min' => 'La nota debe tener al menos 3 caracteres.',
            'content.max' => 'La nota no puede superar los 1000 caracteres.',
            'priority.in' => 'La prioridad seleccionada no es válida.',
        ];
    }
}
