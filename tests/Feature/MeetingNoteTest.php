<?php

namespace Tests\Feature;

use App\Models\MeetingNote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MeetingNoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_publish_a_meeting_note(): void
    {
        $response = $this->withSession(['admin_web_token' => config('app.admin_api_token')])
            ->post('/admin/meetings', [
                'title' => '次回Podcastの作戦会議',
                'meeting_date' => '2026-12-06',
                'participants' => 'オズ、ナオキ',
                'summary' => '次回扱うテーマについて話しました。',
                'decisions' => '来週収録する。',
                'stage' => 'planning',
                'save_mode' => 'publish',
            ]);

        $note = MeetingNote::query()->firstOrFail();

        $response->assertRedirect(route('admin.meetings.edit', $note));
        $this->assertTrue($note->is_public);
        $this->assertNotNull($note->published_at);
        $this->assertSame('podcast', $note->slug);
    }

    public function test_public_api_lists_and_shows_published_meeting_notes(): void
    {
        MeetingNote::query()->create([
            'title' => '公開ミーティング',
            'slug' => 'open-meeting',
            'meeting_date' => '2026-12-06',
            'participants' => 'メンバーA、メンバーB',
            'summary' => '話した内容です。',
            'decisions' => '決定事項です。',
            'stage' => 'recording',
            'is_public' => true,
            'published_at' => now()->subMinute(),
        ]);

        MeetingNote::query()->create([
            'title' => '下書きミーティング',
            'slug' => 'draft-meeting',
            'meeting_date' => '2026-12-05',
            'summary' => '非公開です。',
            'stage' => 'planning',
            'is_public' => false,
        ]);

        $this->getJson('/api/meeting-notes')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'open-meeting')
            ->assertJsonMissing(['summary' => '話した内容です。']);

        $this->getJson('/api/meeting-notes/open-meeting')
            ->assertOk()
            ->assertJsonPath('data.summary', '話した内容です。')
            ->assertJsonPath('data.decisions', '決定事項です。');

        $this->getJson('/api/meeting-notes/draft-meeting')->assertNotFound();
    }

    public function test_admin_dashboard_links_to_meeting_notes(): void
    {
        $this->withSession(['admin_web_token' => config('app.admin_api_token')])
            ->get('/admin')
            ->assertOk()
            ->assertSee('地下室・ミーティング記録');
    }

    public function test_basement_can_publish_and_edit_a_meeting_note_without_admin_token(): void
    {
        $payload = [
            'title' => '地下室から投稿した会議',
            'meeting_date' => '2026-12-06',
            'participants' => 'メンバーA、メンバーB',
            'summary' => '収録前に話したことです。',
            'decisions' => '次回のテーマを決めました。',
            'stage' => 'planning',
        ];

        $created = $this->postJson('/api/meeting-notes', $payload)
            ->assertCreated()
            ->assertJsonPath('data.title', '地下室から投稿した会議')
            ->assertJsonPath('data.summary', '収録前に話したことです。');

        $slug = $created->json('data.slug');
        $note = MeetingNote::query()->where('slug', $slug)->firstOrFail();
        $this->assertTrue($note->is_public);
        $this->assertNotNull($note->published_at);

        $this->putJson('/api/meeting-notes/'.$slug, [
            ...$payload,
            'title' => '編集した会議タイトル',
            'summary' => '編集後の内容です。',
        ])
            ->assertOk()
            ->assertJsonPath('data.title', '編集した会議タイトル')
            ->assertJsonPath('data.summary', '編集後の内容です。');

        $this->getJson('/api/meeting-notes/'.$slug)
            ->assertOk()
            ->assertJsonPath('data.summary', '編集後の内容です。');
    }

    public function test_custom_domain_can_submit_meeting_notes_across_origins(): void
    {
        $this->withHeaders([
            'Origin' => 'https://nichijobase.com',
            'Access-Control-Request-Method' => 'POST',
            'Access-Control-Request-Headers' => 'content-type',
        ])->options('/api/meeting-notes')
            ->assertNoContent()
            ->assertHeader('Access-Control-Allow-Origin', 'https://nichijobase.com')
            ->assertHeader('Access-Control-Allow-Methods', 'POST');
    }
}
