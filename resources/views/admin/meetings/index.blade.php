<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>地下室・ミーティング記録 | 日常BASE</title>
        <style>
            body { margin: 0; background: #111; color: #f7f0e7; font-family: ui-sans-serif, -apple-system, BlinkMacSystemFont, "Hiragino Kaku Gothic ProN", sans-serif; }
            .shell { width: min(1080px, calc(100% - 24px)); margin: 0 auto; padding: 24px 0 48px; }
            .panel { background: #191919; border: 1px solid #3f3f3f; border-radius: 18px; padding: 24px; }
            .topbar, .actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
            .topbar { justify-content: space-between; margin-bottom: 24px; }
            h1 { margin: 0; font-size: 2rem; } p, .muted { color: #aaa; line-height: 1.7; }
            table { width: 100%; border-collapse: collapse; }
            th, td { padding: 14px 10px; border-bottom: 1px solid #333; text-align: left; vertical-align: top; }
            th { color: #aaa; font-weight: normal; }
            .badge { display: inline-block; padding: 5px 10px; border: 1px solid #555; border-radius: 999px; font-size: .85rem; }
            button, a { font: inherit; }
            .primary, .secondary, .danger { display: inline-block; border-radius: 999px; padding: 10px 14px; cursor: pointer; text-decoration: none; }
            .primary { border: 0; background: #f7f0e7; color: #111; }
            .secondary { border: 1px solid #555; background: transparent; color: #f7f0e7; }
            .danger { border: 0; background: #8c1d18; color: #fff; }
            .status { margin-bottom: 18px; padding: 13px 15px; border-radius: 14px; background: rgba(80, 180, 110, .16); color: #a9e6b8; }
            @media (max-width: 720px) { table, thead, tbody, tr, th, td { display: block; } thead { display: none; } td { padding: 10px 0; } }
        </style>
    </head>
    <body>
        <main class="shell">
            <section class="panel">
                <div class="topbar">
                    <div>
                        <h1>地下室・ミーティング記録</h1>
                        <p>Podcastになる前の話し合いを保存します。</p>
                    </div>
                    <div class="actions">
                        <a class="secondary" href="{{ route('admin.dashboard') }}">管理トップへ</a>
                        <a class="primary" href="{{ route('admin.meetings.create') }}">新規記録</a>
                    </div>
                </div>

                @if (session('status'))
                    <div class="status">{{ session('status') }}</div>
                @endif

                <table>
                    <thead><tr><th>日付</th><th>仮タイトル</th><th>進行状況</th><th>公開状態</th><th>操作</th></tr></thead>
                    <tbody>
                        @forelse ($notes as $note)
                            <tr>
                                <td>{{ $note->meeting_date->format('Y/m/d') }}</td>
                                <td><strong>{{ $note->title }}</strong><div class="muted">{{ $note->participants ?: '参加者未設定' }}</div></td>
                                <td><span class="badge">{{ ['planning' => '企画中', 'recording' => '収録予定', 'published' => 'Podcast公開済み'][$note->stage] ?? $note->stage }}</span></td>
                                <td>{{ $note->is_public ? '公開' : '下書き' }}</td>
                                <td>
                                    <div class="actions">
                                        <a class="secondary" href="{{ route('admin.meetings.edit', $note) }}">編集</a>
                                        @if ($note->is_public)
                                            <a class="secondary" href="{{ config('app.front_url', 'http://localhost:3000').'/secret/meetings/'.$note->slug }}" target="_blank" rel="noreferrer">表示</a>
                                        @endif
                                        <form method="POST" action="{{ route('admin.meetings.destroy', $note) }}" onsubmit="return confirm('この記録を削除しますか？');">
                                            @csrf @method('DELETE')
                                            <button class="danger" type="submit">削除</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5">ミーティング記録はまだありません。</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </main>
    </body>
</html>
