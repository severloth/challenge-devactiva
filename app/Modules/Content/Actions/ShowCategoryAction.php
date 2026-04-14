<?php

namespace App\Modules\Content\Actions;

use App\Modules\Content\DataObjects\CategoryData;
use App\Modules\Content\Models\Category;
use Illuminate\Http\JsonResponse;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowCategoryAction
{
    use AsAction;

    public function handle(Category $category): CategoryData
    {
        return CategoryData::fromModel($category);
    }

    public function asController(Category $category): JsonResponse
    {
        return response()->json(['data' => $this->handle($category)->toArray()]);
    }
}
