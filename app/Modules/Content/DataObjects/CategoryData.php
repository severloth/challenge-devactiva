<?php

namespace App\Modules\Content\DataObjects;

use App\Modules\Content\Models\Category;

readonly class CategoryData
{
    public function __construct(
        public int $id,
        public string $name,
        public ?string $description,
        public string $status,
        public string $createdAt,
    ) {}

    public static function fromModel(Category $category): self
    {
        return new self(
            id: $category->id,
            name: $category->name,
            description: $category->description,
            status: $category->status,
            createdAt: $category->created_at->toISOString(),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'status' => $this->status,
            'created_at' => $this->createdAt,
        ];
    }
}
