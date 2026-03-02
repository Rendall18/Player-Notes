<?php

namespace App\Repositories;

use App\Models\PlayerNoteCategory;
use App\Repositories\Contracts\PlayerNoteCategoryRepositoryInterface;
use Illuminate\Support\Collection;

class PlayerNoteCategoryRepository implements PlayerNoteCategoryRepositoryInterface
{
    public function active(): Collection
    {
        return PlayerNoteCategory::active()->get();
    }

    public function nameMap(): Collection
    {
        return PlayerNoteCategory::query()->pluck('name', 'id');
    }
}

