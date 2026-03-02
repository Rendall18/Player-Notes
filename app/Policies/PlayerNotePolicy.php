<?php

namespace App\Policies;

use App\Models\PlayerNote;
use App\Models\User;
use App\Support\PlayerNoteAcl;

class PlayerNotePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo(PlayerNoteAcl::PERMISSION_VIEW);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo(PlayerNoteAcl::PERMISSION_CREATE);
    }

    public function viewAudit(User $user): bool
    {
        return $user->hasPermissionTo(PlayerNoteAcl::PERMISSION_VIEW_AUDIT);
    }

    public function viewConfidential(User $user): bool
    {
        return $user->hasPermissionTo(PlayerNoteAcl::PERMISSION_VIEW_CONFIDENTIAL);
    }

    public function update(User $user, PlayerNote $note): bool
    {
        // Only the author can edit their own note
        // Admin can edit any note
        return $note->author_id === $user->id
            || $user->hasRole(PlayerNoteAcl::ROLE_ADMIN);
    }

    public function delete(User $user, PlayerNote $note): bool
    {
        // Author can delete own notes, admin can delete any note,
        // and explicit permission grants broader delete capability.
        return $note->author_id === $user->id
            || $user->hasRole(PlayerNoteAcl::ROLE_ADMIN)
            || $user->hasPermissionTo(PlayerNoteAcl::PERMISSION_DELETE);
    }
}
