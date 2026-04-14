<?php

namespace App\Modules\Content\Actions;

use App\Modules\Content\Contracts\CategoryRepositoryInterface;
use App\Modules\Content\DataObjects\CategoryData;
use Illuminate\Http\JsonResponse;
use Lorisleiva\Actions\Concerns\AsAction;

class ListCategoriesAction
{
    use AsAction;

    public function __construct(private readonly CategoryRepositoryInterface $categories) {}

    public function handle(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return $this->categories->paginate();
    }

    public function asController(): JsonResponse
    {
        $paginator = $this->handle();

        return response()->json([
            'data' => $paginator->map(fn ($c) => CategoryData::fromModel($c)->toArray())->values(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }
}
