<?php

namespace App\Repositories;

use App\Repositories\Contracts\ActivityRepositoryInterface;
use Illuminate\Support\Collection;
use Spatie\Activitylog\Models\Activity;

class ActivityRepository implements ActivityRepositoryInterface
{
    public function getBySubject(string $subjectType, int $subjectId): Collection
    {
        return Activity::query()
            ->where('subject_type', $subjectType)
            ->where('subject_id', $subjectId)
            ->with('causer')
            ->latest()
            ->get();
    }
}

