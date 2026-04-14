<?php

namespace App\Modules\Content\Actions;

use App\Modules\Content\Contracts\ArticleRepositoryInterface;
use App\Modules\Content\DataObjects\ArticleData;
use App\Modules\Content\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateArticleAction
{
    use AsAction;

    public function __construct(private readonly ArticleRepositoryInterface $articles) {}

    public function authorize(ActionRequest $request): bool
    {
        $user = $request->user();

        if (!$user || !$user->isActive()) {
            abort(403, 'Solo usuarios activos pueden crear artículos.');
        }

        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'status' => ['sometimes', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
        ];
    }

    public function handle(int $userId, array $data): Article
    {
        $slug = $this->generateUniqueSlug($data['title']);

        $articleData = [
            'user_id' => $userId,
            'title' => $data['title'],
            'slug' => $slug,
            'content' => $data['content'],
            'status' => $data['status'] ?? 'draft',
            'published_at' => $data['published_at'] ?? null,
        ];

        return $this->articles->create($articleData, $data['category_ids']);
    }

    public function asController(ActionRequest $request): JsonResponse
    {
        $article = $this->handle($request->user()->id, $request->validated());

        return response()->json(['data' => ArticleData::fromModel($article)->toArray()], 201);
    }

    private function generateUniqueSlug(string $title): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $counter = 1;

        while (!$this->articles->isSlugUnique($slug)) {
            $slug = $original . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
