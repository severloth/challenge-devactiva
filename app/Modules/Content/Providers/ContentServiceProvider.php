<?php

namespace App\Modules\Content\Providers;

use App\Modules\Content\Contracts\ArticleRepositoryInterface;
use App\Modules\Content\Contracts\CategoryRepositoryInterface;
use App\Modules\Content\Repositories\ArticleRepository;
use App\Modules\Content\Repositories\CategoryRepository;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ContentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(ArticleRepositoryInterface::class, ArticleRepository::class);
    }

    public function boot(): void
    {
        Route::middleware('api')
            ->prefix('api')
            ->group(__DIR__ . '/../Routes/api.php');
    }
}
