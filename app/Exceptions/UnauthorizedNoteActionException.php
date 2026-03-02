<?php

namespace App\Exceptions;

use Exception;

class UnauthorizedNoteActionException extends Exception
{
    public function __construct(string $action = 'realizar esta acción')
    {
        // Internal message for user-facing exceptions is kept in Spanish
        parent::__construct("No tienes los permisos necesarios para {$action} sobre esta nota.");
    }
}
