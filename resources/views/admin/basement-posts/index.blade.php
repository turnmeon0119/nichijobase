<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>地下室の投稿管理 | 日常BASE</title>
        <style>
            body { margin: 0; background: #111; color: #f7f0e7; font-family: ui-sans-serif, -apple-system, BlinkMacSystemFont, "Hiragino Kaku Gothic ProN", sans-serif; }
            .shell { width: min(980px, calc(100% - 24px)); margin: 0 auto; padding: 24px 0 48px; }
            .panel { background: #191919; border: 1px solid #3f3f3f; border-radius: 18px; padding: 24px; }
            .topbar, .actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
            .topbar { justify-content: space-between; margin-bottom: 24px; }
            h1 { margin: 0; font-size: 2rem; } p, .muted { color: #aaa; line-height: 1.7; }
            article { padding: 20px 0; border-bottom: 1px solid #333; }
            article:last-child { border-bottom: 0; }
            .body { margin: 8px 0 14px; color: #f7f0e7; white-space: pre-wrap; }
            label { display: grid; gap: 7px; margin-top: 12px; color: #ccc; font-weight: 700; }
            input, textarea { box-sizing: border-box; width: 100%; border: 1px solid #494949; border-radius: 12px; background: #101010; color: #fff; padding: 11px 12px; font: inherit; }
            textarea { min-height: 150px; resize: vertical; line-height: 1.7; }
            button, a { font: inherit; }
            .secondary, .danger { display: inline-block; border-radius: 999px; padding: 9px 13px; cursor: pointer; text-decoration: none; }
            .secondary { border: 1px solid #555; background: transparent; color: #f7f0e7; }
            .danger { border: 0; background: #8c1d18; color: #fff; }
            .status { margin-bottom: 18px; padding: 13px 15px; border-radius: 14px; background: rgba(80, 180, 110, .16); color: #a9e6b8; }
        </style>
    </head>
    <body>
        <main class="shell">
            <section class="panel">
                <div class="topbar">
                    <div><h1>地下室の着想メモ</h1><p>Podcastになる前の着想と議事録を編集・整理します。</p></div>
                    <a class="secondary" href="{{ route('admin.dashboard') }}">管理トップへ</a>
                </div>
                @if (session('status'))<div class="status">{{ session('status') }}</div>@endif
                @forelse ($posts as $post)
                    <article>
                        <div class="muted">{{ $post->created_at->format('Y/m/d H:i') }}・{{ $post->is_hidden ? '非公開' : '公開中' }}</div>
                        <form method="POST" action="{{ route('admin.basement-posts.update', $post) }}">
                            @csrf @method('PUT')
                            <label>書いた人・参加者<input name="name" maxlength="80" value="{{ old('name', $post->name) }}"></label>
                            <label>仮タイトル／議題<input name="topic" required maxlength="120" value="{{ old('topic', $post->topic ?: '無題のメモ') }}"></label>
                            <label>着想・議事メモ<textarea name="body" required maxlength="5000">{{ old('body', $post->body) }}</textarea></label>
                            <button class="secondary" type="submit">変更を保存</button>
                        </form>
                        <div class="actions">
                            <form method="POST" action="{{ $post->is_hidden ? route('admin.basement-posts.unhide', $post) : route('admin.basement-posts.hide', $post) }}">
                                @csrf @method('PATCH')
                                <button class="secondary" type="submit">{{ $post->is_hidden ? '再公開' : '非公開' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.basement-posts.destroy', $post) }}" onsubmit="return confirm('この投稿を削除しますか？');">
                                @csrf @method('DELETE')
                                <button class="danger" type="submit">削除</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p>投稿はまだありません。</p>
                @endforelse
            </section>
        </main>
    </body>
</html>
