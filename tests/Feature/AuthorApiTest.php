<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Author;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_registered_authors(): void
    {
        $this->getJson('/api/authors')
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('data.0.name', 'オズ')
            ->assertJsonPath('data.1.name', 'が☆ジェームズ')
            ->assertJsonPath('data.4.name', 'PeckWillMadeIt');
    }

    public function test_it_shows_only_published_articles_for_an_author(): void
    {
        $author = Author::query()->where('slug', 'ga-james')->firstOrFail();

        Article::query()->create([
            'author_id' => $author->id,
            'title' => '公開記事',
            'slug' => 'published-by-author',
            'body' => '本文',
            'published_at' => now()->subMinute(),
            'is_public' => true,
        ]);

        Article::query()->create([
            'author_id' => $author->id,
            'title' => '下書き記事',
            'slug' => 'draft-by-author',
            'body' => '本文',
            'is_public' => false,
        ]);

        $this->getJson('/api/authors/ga-james')
            ->assertOk()
            ->assertJsonPath('data.name', 'が☆ジェームズ')
            ->assertJsonCount(1, 'data.articles')
            ->assertJsonPath('data.articles.0.slug', 'published-by-author')
            ->assertJsonPath('data.articles.0.author.slug', 'ga-james');
    }

    public function test_article_api_includes_registered_author(): void
    {
        $author = Author::query()->where('slug', 'oz')->firstOrFail();

        Article::query()->create([
            'author_id' => $author->id,
            'title' => '投稿者つき記事',
            'slug' => 'article-with-author',
            'body' => '本文',
            'published_at' => now()->subMinute(),
            'is_public' => true,
        ]);

        $this->getJson('/api/articles/article-with-author')
            ->assertOk()
            ->assertJsonPath('data.author.name', 'オズ')
            ->assertJsonPath('data.author.slug', 'oz');
    }
}
