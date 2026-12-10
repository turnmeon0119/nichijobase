<?php

namespace Tests\Feature;

use App\Models\BasementPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BasementPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_leave_an_idea_note(): void
    {
        $this->postJson('/api/basement-posts', [
            'name' => '来訪者',
            'topic' => '次回のPodcast案',
            'body' => '話したいことと次のアクションを残します。',
        ])->assertCreated()
            ->assertJsonPath('data.name', '来訪者')
            ->assertJsonPath('data.topic', '次回のPodcast案')
            ->assertJsonStructure(['data' => ['edit_token']]);

        $this->assertDatabaseHas('basement_posts', ['body' => '話したいことと次のアクションを残します。']);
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

    public function test_author_can_edit_with_the_returned_token(): void
    {
        $created = $this->postJson('/api/basement-posts', [
            'topic' => '最初の議題',
            'body' => '最初のメモ',
        ])->assertCreated()->json('data');

        $this->patchJson("/api/basement-posts/{$created['id']}", [
            'edit_token' => $created['edit_token'],
            'name' => '編集者',
            'topic' => '更新した議題',
            'body' => '更新した議事メモ',
        ])->assertOk()->assertJsonPath('data.topic', '更新した議題');

        $this->assertDatabaseHas('basement_posts', [
            'id' => $created['id'],
            'topic' => '更新した議題',
            'body' => '更新した議事メモ',
        ]);
    }

    public function test_other_visitors_cannot_edit_or_delete_posts(): void
    {
        $post = BasementPost::query()->create([
            'topic' => '残す議題',
            'body' => '残す',
            'edit_token_hash' => bcrypt('correct-token'),
        ]);

        $this->patchJson("/api/basement-posts/{$post->id}", [
            'edit_token' => 'wrong-token',
            'topic' => '変更',
            'body' => '変更',
        ])->assertForbidden();
        $this->deleteJson("/api/basement-posts/{$post->id}")->assertUnauthorized();
    }
}
