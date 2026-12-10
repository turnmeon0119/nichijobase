<?php

namespace Tests\Feature;

use App\Models\BasementPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BasementPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_leave_a_short_post(): void
    {
        $this->postJson('/api/basement-posts', [
            'name' => '来訪者',
            'body' => 'ここに一言を置いていきます。',
        ])->assertCreated()->assertJsonPath('data.name', '来訪者');

        $this->assertDatabaseHas('basement_posts', ['body' => 'ここに一言を置いていきます。']);
    }

    public function test_hidden_posts_are_not_publicly_listed(): void
    {
        BasementPost::query()->create(['body' => '公開', 'is_hidden' => false]);
        BasementPost::query()->create(['body' => '非公開', 'is_hidden' => true]);

        $this->getJson('/api/basement-posts')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.body', '公開');
    }

    public function test_public_cannot_edit_or_delete_posts(): void
    {
        $post = BasementPost::query()->create(['body' => '残す']);

        $this->putJson("/api/basement-posts/{$post->id}", ['body' => '変更'])->assertMethodNotAllowed();
        $this->deleteJson("/api/basement-posts/{$post->id}")->assertUnauthorized();
    }
}
