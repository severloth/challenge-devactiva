<?php

use App\Modules\Content\Actions\CreateArticleAction;
use App\Modules\Content\Actions\CreateCategoryAction;
use App\Modules\Content\Actions\DeleteArticleAction;
use App\Modules\Content\Actions\DeleteCategoryAction;
use App\Modules\Content\Actions\ListArticlesAction;
use App\Modules\Content\Actions\ListCategoriesAction;
use App\Modules\Content\Actions\ShowArticleAction;
use App\Modules\Content\Actions\ShowCategoryAction;
use App\Modules\Content\Actions\UpdateArticleAction;
use App\Modules\Content\Actions\UpdateCategoryAction;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/categories', ListCategoriesAction::class);
    Route::post('/categories', CreateCategoryAction::class);
    Route::get('/categories/{category}', ShowCategoryAction::class);
    Route::put('/categories/{category}', UpdateCategoryAction::class);
    Route::delete('/categories/{category}', DeleteCategoryAction::class);

    Route::get('/articles', ListArticlesAction::class);
    Route::post('/articles', CreateArticleAction::class);
    Route::get('/articles/{article}', ShowArticleAction::class);
    Route::put('/articles/{article}', UpdateArticleAction::class);
    Route::delete('/articles/{article}', DeleteArticleAction::class);
});
