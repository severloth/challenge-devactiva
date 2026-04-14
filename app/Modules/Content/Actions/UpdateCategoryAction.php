<?php

namespace App\Modules\Content\Actions;

use App\Modules\Content\Contracts\CategoryRepositoryInterface;
use App\Modules\Content\DataObjects\CategoryData;
use App\Modules\Content\Models\Category;
use Illuminate\Http\JsonResponse;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateCategoryAction
{
    use AsAction;

    public function __construct(private readonly CategoryRepositoryInterface $categories) {}

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'in:active,inactive'],
        ];
    }

    public function handle(Category $category, array $data): Category
    {
        return $this->categories->update($category, $data);
    }

    public function asController(ActionRequest $request, Category $category): JsonResponse
    {
        $updated = $this->handle($category, $request->validated());

        return response()->json(['data' => CategoryData::fromModel($updated)->toArray()]);
    }
}
