<?php

use App\Modules\Content\Models\Article;
use App\Modules\Content\Models\Category;
use App\Modules\IAM\Models\User;

it('returns a list of articles', function () {
    $user = User::factory()->create();
    Article::factory(3)->create();

    $response = $this->actingAs($user, 'sanctum')->getJson('/api/articles');

    expect($response->status())->toBe(200);
});

it('creates an article and returns 201', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $response = $this->actingAs($user, 'sanctum')->postJson('/api/articles', [
        'title' => 'Mi primer artículo',
        'content' => 'Contenido del artículo.',
        'category_ids' => [$category->id],
    ]);

    expect($response->status())->toBe(201);
});

it('generates the slug from the title', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $response = $this->actingAs($user, 'sanctum')->postJson('/api/articles', [
        'title' => 'Mi Artículo de Prueba',
        'content' => 'Contenido.',
        'category_ids' => [$category->id],
    ]);

    expect($response->json('data.slug'))->toBe('mi-articulo-de-prueba');
});

it('updates an article and returns 200', function () {
    $user = User::factory()->create();
    $article = Article::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user, 'sanctum')->putJson("/api/articles/{$article->id}", [
        'title' => 'Título actualizado',
    ]);

    expect($response->status())->toBe(200);
});

it('deletes an article and returns 204', function () {
    $user = User::factory()->create();
    $article = Article::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/articles/{$article->id}");

    expect($response->status())->toBe(204);
});
