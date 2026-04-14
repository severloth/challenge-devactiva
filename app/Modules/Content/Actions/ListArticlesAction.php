<?php

namespace App\Modules\Content\Actions;

use App\Modules\Content\Contracts\ArticleRepositoryInterface;
use App\Modules\Content\DataObjects\ArticleData;
use Illuminate\Http\JsonResponse;
use Lorisleiva\Actions\Concerns\AsAction;

class ListArticlesAction
{
    use AsAction;

    public function __construct(private readonly ArticleRepositoryInterface $articles) {}

    public function handle(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return $this->articles->paginate();
    }

    public function asController(): JsonResponse
    {
        $paginator = $this->handle();

        return response()->json([
            'data' => $paginator->map(fn ($a) => ArticleData::fromModel($a)->toArray())->values(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }
}
