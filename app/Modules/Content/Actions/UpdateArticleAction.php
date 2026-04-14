<?php

namespace App\Modules\Content\Actions;

use App\Modules\Content\Contracts\ArticleRepositoryInterface;
use App\Modules\Content\DataObjects\ArticleData;
use App\Modules\Content\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateArticleAction
{
    use AsAction;

    public function __construct(private readonly ArticleRepositoryInterface $articles) {}

    public function authorize(ActionRequest $request): bool
    {
        $user = $request->user();

        if (!$user || !$user->isActive()) {
            abort(403, 'Solo usuarios activos pueden editar artículos.');
        }

        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'content' => ['sometimes', 'string'],
            'status' => ['sometimes', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'category_ids' => ['sometimes', 'array', 'min:1'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
        ];
    }

    public function handle(Article $article, array $data): Article
    {
        $articleData = array_filter([
            'title' => $data['title'] ?? null,
            'content' => $data['content'] ?? null,
            'status' => $data['status'] ?? null,
            'published_at' => array_key_exists('published_at', $data) ? $data['published_at'] : false,
        ], fn ($v) => $v !== null && $v !== false);

        if (isset($data['title'])) {
            $articleData['slug'] = $this->generateUniqueSlug($data['title'], $article->id);
        }

        $categoryIds = $data['category_ids'] ?? null;

        return $this->articles->update($article, $articleData, $categoryIds);
    }

    public function asController(ActionRequest $request, Article $article): JsonResponse
    {
        $updated = $this->handle($article, $request->validated());

        return response()->json(['data' => ArticleData::fromModel($updated)->toArray()]);
    }

    private function generateUniqueSlug(string $title, int $exceptId): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $counter = 1;

        while (!$this->articles->isSlugUnique($slug, $exceptId)) {
            $slug = $original . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
