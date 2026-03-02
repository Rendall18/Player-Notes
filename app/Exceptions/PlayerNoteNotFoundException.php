<?php

namespace App\Exceptions;

use Exception;

class PlayerNoteNotFoundException extends Exception
{
    public function __construct(
        private readonly int $noteId
    ) {
        parent::__construct('La nota solicitada no fue encontrada o no está disponible.');
    }

    public function noteId(): int
    {
        return $this->noteId;
    }
}
