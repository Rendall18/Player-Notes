<?php

namespace App\Exceptions;

use Exception;

class PlayerNoteMediaNotFoundException extends Exception
{
    public function __construct(
        private readonly int $mediaId
    ) {
        parent::__construct('El adjunto solicitado no fue encontrado o no está disponible.');
    }

    public function mediaId(): int
    {
        return $this->mediaId;
    }
}
