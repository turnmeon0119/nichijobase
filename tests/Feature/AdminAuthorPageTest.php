<?php

namespace Tests\Feature;

use App\Models\Author;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthorPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_author_management_requires_admin_session(): void
    {
        $this->get('/admin/authors')
            ->assertRedirect(route('admin.articles.login'));
    }

    public function test_admin_can_open_author_management(): void
    {
        $this->withSession(['admin_web_token' => config('app.admin_api_token')])
            ->get('/admin/authors')
            ->assertOk()
            ->assertSee('投稿者管理')
            ->assertSee('新しい投稿者を追加')
            ->assertSee('が☆ジェームズ');
    }

    public function test_admin_can_create_an_author(): void
    {
        $response = $this->withSession(['admin_web_token' => config('app.admin_api_token')])
            ->post('/admin/authors', [
                'name' => '新しい投稿者',
                'slug' => 'new-author',
                'bio' => 'プロフィール本文',
                'sort_order' => 10,
                'is_active' => '1',
            ]);

        $author = Author::query()->where('slug', 'new-author')->firstOrFail();

        $response->assertRedirect(route('admin.authors.edit', $author));
        $this->assertDatabaseHas('authors', [
            'id' => $author->id,
            'name' => '新しい投稿者',
            'bio' => 'プロフィール本文',
            'sort_order' => 10,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_quick_create_an_author_from_article_form(): void
    {
        $response = $this->withSession(['admin_web_token' => config('app.admin_api_token')])
            ->postJson('/admin/authors/quick', [
                'name' => '記事画面から追加',
            ]);

        $author = Author::query()->where('name', '記事画面から追加')->firstOrFail();

        $response
            ->assertCreated()
            ->assertJsonPath('author.id', $author->id)
            ->assertJsonPath('author.name', '記事画面から追加');
        $this->assertTrue($author->is_active);
        $this->assertNotEmpty($author->slug);
    }

    public function test_admin_can_update_and_hide_an_author(): void
    {
        $author = Author::query()->where('slug', 'junpei')->firstOrFail();

        $response = $this->withSession(['admin_web_token' => config('app.admin_api_token')])
            ->put('/admin/authors/'.$author->id, [
                'name' => '順平（編集後）',
                'slug' => 'junpei-updated',
                'bio' => '更新プロフィール',
                'sort_order' => 20,
                'is_active' => '0',
            ]);

        $response->assertRedirect(route('admin.authors.edit', $author));
        $this->assertDatabaseHas('authors', [
            'id' => $author->id,
            'name' => '順平（編集後）',
            'slug' => 'junpei-updated',
            'is_active' => false,
        ]);
    }

    public function test_author_slug_must_be_unique(): void
    {
        $response = $this->withSession(['admin_web_token' => config('app.admin_api_token')])
            ->from('/admin/authors/create')
            ->post('/admin/authors', [
                'name' => '重複投稿者',
                'slug' => 'junpei',
                'sort_order' => 10,
                'is_active' => '1',
            ]);

        $response->assertRedirect('/admin/authors/create')
            ->assertSessionHasErrors('slug');
    }
}
