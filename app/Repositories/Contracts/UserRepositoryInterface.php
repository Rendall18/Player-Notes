<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryInterface
{
    /**
     * Find a user by their ID
     *
     * @param int $id
     * @return User|null
     */
    public function findById(int $id): ?User;
}
