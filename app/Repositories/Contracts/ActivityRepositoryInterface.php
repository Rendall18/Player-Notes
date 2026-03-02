<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

interface ActivityRepositoryInterface
{
    public function getBySubject(string $subjectType, int $subjectId): Collection;
}

