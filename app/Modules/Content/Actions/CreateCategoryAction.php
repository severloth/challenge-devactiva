<?php

namespace App\Modules\Content\Actions;

use App\Modules\Content\Contracts\CategoryRepositoryInterface;
use App\Modules\Content\DataObjects\CategoryData;
use App\Modules\Content\Models\Category;
use Illuminate\Http\JsonResponse;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateCategoryAction
{
    use AsAction;

    public function __construct(private readonly CategoryRepositoryInterface $categories) {}

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'in:active,inactive'],
        ];
    }

    public function handle(array $data): Category
    {
        return $this->categories->create($data);
    }

    public function asController(ActionRequest $request): JsonResponse
    {
        $category = $this->handle($request->validated());

        return response()->json(['data' => CategoryData::fromModel($category)->toArray()], 201);
    }
}
