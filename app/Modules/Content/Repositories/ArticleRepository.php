<?php

namespace App\Modules\Content\Repositories;

use App\Modules\Content\Contracts\ArticleRepositoryInterface;
use App\Modules\Content\Models\Article;
use Illuminate\Pagination\LengthAwarePaginator;

class ArticleRepository implements ArticleRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Article::with(['author', 'categories'])->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Article
    {
        return Article::with(['author', 'categories'])->find($id);
    }

    public function create(array $data, array $categoryIds): Article
    {
        $article = Article::create($data);
        $article->categories()->sync($categoryIds);

        return $article->load(['author', 'categories']);
    }

    public function update(Article $article, array $data, ?array $categoryIds): Article
    {
        $article->update($data);

        if ($categoryIds !== null) {
            $article->categories()->sync($categoryIds);
        }

        return $article->fresh(['author', 'categories']);
    }

    public function delete(Article $article): void
    {
        $article->categories()->detach();
        $article->delete();
    }

    public function isSlugUnique(string $slug, ?int $exceptId = null): bool
    {
        $query = Article::where('slug', $slug);

        if ($exceptId) {
            $query->where('id', '!=', $exceptId);
        }

        return $query->doesntExist();
    }
}
