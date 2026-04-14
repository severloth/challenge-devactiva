<?php

namespace App\Modules\Content\Actions;

use App\Modules\Content\Contracts\ArticleRepositoryInterface;
use App\Modules\Content\Models\Article;
use Lorisleiva\Actions\Concerns\AsAction;
use Illuminate\Http\JsonResponse;

class DeleteArticleAction
{
    use AsAction;

    public function __construct(private readonly ArticleRepositoryInterface $articles) {}

    public function handle(Article $article): void
    {
        $this->articles->delete($article);
    }

    public function asController(Article $article): JsonResponse
    {
        $this->handle($article);

        return response()->json(null, 204);
    }
}
