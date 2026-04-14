<?php

namespace App\Modules\Content\DataObjects;

use App\Modules\Content\Models\Article;
use App\Modules\IAM\DataObjects\UserData;

readonly class ArticleData
{
    public function __construct(
        public int $id,
        public string $title,
        public string $slug,
        public string $content,
        public string $status,
        public ?string $publishedAt,
        public UserData $author,
        public array $categories,
        public string $createdAt,
        public string $updatedAt,
    ) {}

    public static function fromModel(Article $article): self
    {
        return new self(
            id: $article->id,
            title: $article->title,
            slug: $article->slug,
            content: $article->content,
            status: $article->status,
            publishedAt: $article->published_at?->toISOString(),
            author: UserData::fromModel($article->author),
            categories: $article->categories->map(fn ($c) => CategoryData::fromModel($c)->toArray())->all(),
            createdAt: $article->created_at->toISOString(),
            updatedAt: $article->updated_at->toISOString(),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'status' => $this->status,
            'published_at' => $this->publishedAt,
            'author' => $this->author->toArray(),
            'categories' => $this->categories,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
