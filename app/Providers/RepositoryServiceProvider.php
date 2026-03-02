<?php

namespace App\Providers;

use App\Repositories\ActivityRepository;
use App\Repositories\Contracts\ActivityRepositoryInterface;
use App\Repositories\Contracts\MediaRepositoryInterface;
use App\Repositories\Contracts\PlayerNoteCategoryRepositoryInterface;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use App\Repositories\MediaRepository;
use App\Repositories\PlayerNoteCategoryRepository;
use App\Repositories\PlayerNoteRepository;
use App\Repositories\Contracts\PlayerRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\UserRepository;
use App\Repositories\PlayerRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            PlayerNoteRepositoryInterface::class,
            PlayerNoteRepository::class,
        );
        $this->app->bind(
            PlayerRepositoryInterface::class,
            PlayerRepository::class,
        );
        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class,
        );
        $this->app->bind(
            MediaRepositoryInterface::class,
            MediaRepository::class,
        );
        $this->app->bind(
            ActivityRepositoryInterface::class,
            ActivityRepository::class,
        );
        $this->app->bind(
            PlayerNoteCategoryRepositoryInterface::class,
            PlayerNoteCategoryRepository::class,
        );
    }
}
