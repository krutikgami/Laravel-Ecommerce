<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Repositories\Interfaces\AuthInterface::class,
            \App\Repositories\AuthRepository::class
        );

        $this->app->bind(
            \App\Repositories\Interfaces\ProductDraftInterface::class,
            \App\Repositories\ProductDraftRepository::class
        );

        $this->app->bind(
            \App\Repositories\Interfaces\CategoryInterface::class,
            \App\Repositories\CategoryRepository::class
        );

        $this->app->bind(
            \App\Repositories\Interfaces\ProductPublishInterface::class,
            \App\Repositories\ProductPublishRepository::class
        );

        $this->app->bind(
            \App\Repositories\Interfaces\MoleculeInterface::class,
            \App\Repositories\MoleculeRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
