<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

interface PlayerNoteCategoryRepositoryInterface
{
    public function active(): Collection;

    public function nameMap(): Collection;
}

