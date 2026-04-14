<?php

namespace App\Modules\Content\Actions;

use App\Modules\Content\Contracts\CategoryRepositoryInterface;
use App\Modules\Content\Models\Category;
use Lorisleiva\Actions\Concerns\AsAction;

class DeleteCategoryAction
{
    use AsAction;

    public function __construct(private readonly CategoryRepositoryInterface $categories) {}

    public function handle(Category $category): void
    {
        if ($category->hasArticles()) {
            abort(422, 'No se puede eliminar una categoría que tiene artículos asociados.');
        }

        $this->categories->delete($category);
    }

    public function asController(Category $category): \Illuminate\Http\JsonResponse
    {
        $this->handle($category);

        return response()->json(null, 204);
    }
}
