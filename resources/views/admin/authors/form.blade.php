<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $author ? '投稿者を編集' : '投稿者を追加' }} | 日常BASE</title>
        <style>
            body { margin: 0; background: #f7f7f8; color: #171717; font-family: ui-sans-serif, -apple-system, BlinkMacSystemFont, "Hiragino Kaku Gothic ProN", sans-serif; }
            .shell { width: min(760px, calc(100% - 24px)); margin: 0 auto; padding: 24px 0 48px; }
            .panel { background: #fff; border: 1px solid #e4e4e7; border-radius: 16px; box-shadow: 0 10px 30px rgba(24, 24, 27, 0.06); padding: 24px; }
            .topbar { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; flex-wrap: wrap; }
            h1 { margin: 0; font-size: 2rem; }
            p { margin: 8px 0 0; color: #52525b; line-height: 1.7; }
            form.main { display: grid; gap: 20px; }
            label { display: grid; gap: 8px; font-weight: 700; }
            input[type="text"], input[type="number"], textarea { width: 100%; box-sizing: border-box; border: 1px solid #d4d4d8; border-radius: 12px; padding: 12px 14px; background: #fff; color: #171717; font: inherit; }
            textarea { min-height: 220px; resize: vertical; line-height: 1.8; }
            .hint { color: #71717a; font-size: 0.9rem; font-weight: 400; line-height: 1.6; }
            .check { display: flex; align-items: flex-start; gap: 10px; font-weight: 700; }
            .check input { width: 20px; height: 20px; margin-top: 2px; }
            .actions { display: flex; gap: 10px; flex-wrap: wrap; }
            button, a { font: inherit; }
            .primary, .secondary { border-radius: 999px; padding: 11px 18px; text-decoration: none; cursor: pointer; }
            .primary { border: 0; background: #171717; color: #fff; }
            .secondary { background: #fff; color: #171717; border: 1px solid #d4d4d8; }
            .status { margin-bottom: 18px; padding: 12px 14px; border-radius: 16px; background: rgba(38, 92, 52, 0.12); color: #265c34; }
            .errors { margin-bottom: 18px; padding: 12px 16px; border-radius: 16px; background: rgba(140, 29, 24, 0.1); color: #8c1d18; }
            .errors ul { margin: 0; padding-left: 20px; }
            @media (max-width: 640px) { .panel { padding: 18px; } }
        </style>
    </head>
    <body>
        <main class="shell">
            <section class="panel">
                <div class="topbar">
                    <div>
                        <h1>{{ $author ? '投稿者を編集' : '投稿者を追加' }}</h1>
                        <p>ここで登録すると、記事編集画面の投稿者欄から選べます。</p>
                    </div>
                    <a class="secondary" href="{{ route('admin.authors.index') }}">投稿者一覧へ</a>
                </div>

                @if (session('status'))
                    <div class="status">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="errors">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="main" method="POST" action="{{ $author ? route('admin.authors.update', $author) : route('admin.authors.store') }}">
                    @csrf
                    @if ($author)
                        @method('PUT')
                    @endif

                    <label>
                        投稿者名
                        <input type="text" name="name" value="{{ old('name', $author?->name) }}" maxlength="255" required placeholder="例：順平">
                    </label>

                    <label>
                        URL用ID
                        <input type="text" name="slug" value="{{ old('slug', $author?->slug) }}" maxlength="255" inputmode="url" placeholder="例：junpei">
                        <span class="hint">半角英数字とハイフンを推奨します。空欄の場合は自動で作成します。公開URLは <code>/authors/URL用ID</code> です。</span>
                    </label>

                    <label>
                        プロフィール
                        <textarea name="bio" placeholder="投稿者の紹介文を入力">{{ old('bio', $author?->bio) }}</textarea>
                    </label>

                    <label>
                        表示順
                        <input type="number" name="sort_order" value="{{ old('sort_order', $author?->sort_order ?? $nextSortOrder) }}" min="0" required>
                        <span class="hint">数字が小さい投稿者から先に表示されます。</span>
                    </label>

                    <input type="hidden" name="is_active" value="0">
                    <label class="check">
                        <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $author?->is_active ?? true))>
                        <span>投稿者一覧と新規記事の選択肢に表示する<span class="hint"><br>外しても過去記事の投稿者名と紐づけは残ります。</span></span>
                    </label>

                    <div class="actions">
                        <button class="primary" type="submit">{{ $author ? '変更を保存' : '投稿者を追加' }}</button>
                        <a class="secondary" href="{{ route('admin.authors.index') }}">キャンセル</a>
                    </div>
                </form>
            </section>
        </main>
    </body>
</html>
