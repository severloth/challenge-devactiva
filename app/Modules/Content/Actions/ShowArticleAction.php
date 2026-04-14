<?php

namespace App\Modules\Content\Actions;

use App\Modules\Content\DataObjects\ArticleData;
use App\Modules\Content\Models\Article;
use Illuminate\Http\JsonResponse;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowArticleAction
{
    use AsAction;

    public function handle(Article $article): ArticleData
    {
        $article->loadMissing(['author', 'categories']);

        return ArticleData::fromModel($article);
    }

    public function asController(Article $article): JsonResponse
    {
        return response()->json(['data' => $this->handle($article)->toArray()]);
    }
}
