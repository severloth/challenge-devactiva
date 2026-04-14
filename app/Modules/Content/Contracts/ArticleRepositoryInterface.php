<?php

namespace App\Modules\Content\Contracts;

use App\Modules\Content\Models\Article;
use Illuminate\Pagination\LengthAwarePaginator;

interface ArticleRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?Article;

    public function create(array $data, array $categoryIds): Article;

    public function update(Article $article, array $data, ?array $categoryIds): Article;

    public function delete(Article $article): void;

    public function isSlugUnique(string $slug, ?int $exceptId = null): bool;
}
