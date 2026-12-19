<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>投稿者管理 | 日常BASE</title>
        <style>
            body { margin: 0; background: #f7f7f8; color: #171717; font-family: ui-sans-serif, -apple-system, BlinkMacSystemFont, "Hiragino Kaku Gothic ProN", sans-serif; }
            .shell { width: min(1080px, calc(100% - 24px)); margin: 0 auto; padding: 24px 0 48px; }
            .panel { background: #fff; border: 1px solid #e4e4e7; border-radius: 16px; box-shadow: 0 10px 30px rgba(24, 24, 27, 0.06); padding: 24px; }
            .topbar { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 18px; flex-wrap: wrap; }
            h1 { margin: 0; font-size: 2rem; }
            p { margin: 8px 0 0; color: #52525b; line-height: 1.7; }
            table { width: 100%; border-collapse: collapse; }
            th, td { text-align: left; padding: 14px 10px; border-bottom: 1px solid #e4e4e7; vertical-align: top; }
            th { color: #52525b; font-weight: normal; }
            code { font-size: 0.9rem; overflow-wrap: anywhere; }
            .muted { color: #71717a; font-size: 0.9rem; }
            .badge { display: inline-block; padding: 5px 10px; border-radius: 999px; border: 1px solid #d4d4d8; font-size: 0.85rem; }
            .badge.off { background: #f4f4f5; color: #71717a; }
            .actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
            button, a { font: inherit; }
            .primary, .secondary { border-radius: 999px; padding: 10px 14px; text-decoration: none; }
            .primary { background: #171717; color: #fff; }
            .secondary { background: #fff; color: #171717; border: 1px solid #d4d4d8; }
            .status { margin-bottom: 16px; padding: 12px 14px; border-radius: 16px; background: rgba(38, 92, 52, 0.12); color: #265c34; }
            @media (max-width: 720px) {
                .panel { padding: 18px; }
                table, thead, tbody, tr, th, td { display: block; }
                thead { display: none; }
                tr { padding: 12px 0; border-bottom: 1px solid #e4e4e7; }
                td { padding: 5px 0; border: 0; }
            }
        </style>
    </head>
    <body>
        <main class="shell">
            <section class="panel">
                <div class="topbar">
                    <div>
                        <h1>投稿者管理</h1>
                        <p>記事に表示する投稿者とプロフィールを管理できます。</p>
                    </div>
                    <div class="actions">
                        <a class="secondary" href="{{ route('admin.dashboard') }}">管理トップへ</a>
                        <a class="primary" href="{{ route('admin.authors.create') }}">新しい投稿者を追加</a>
                    </div>
                </div>

                @if (session('status'))
                    <div class="status">{{ session('status') }}</div>
                @endif

                <table>
                    <thead>
                        <tr>
                            <th>表示順</th>
                            <th>投稿者</th>
                            <th>URL用ID</th>
                            <th>記事数</th>
                            <th>状態</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($authors as $author)
                            <tr>
                                <td>{{ $author->sort_order }}</td>
                                <td><strong>{{ $author->name }}</strong></td>
                                <td><code>{{ $author->slug }}</code></td>
                                <td>{{ $author->articles_count }}</td>
                                <td>
                                    <span class="badge {{ $author->is_active ? '' : 'off' }}">
                                        {{ $author->is_active ? '表示中' : '非表示' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a class="secondary" href="{{ route('admin.authors.edit', $author) }}">編集</a>
                                        @if ($author->is_active)
                                            <a class="secondary" href="{{ rtrim(config('app.front_url', 'http://localhost:3000'), '/').'/authors/'.$author->slug }}" target="_blank" rel="noreferrer">表示確認</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6">投稿者はまだ登録されていません。</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </main>
    </body>
</html>
