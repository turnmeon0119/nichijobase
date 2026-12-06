<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $note ? 'ミーティング記録編集' : 'ミーティング記録作成' }} | 日常BASE</title>
        <style>
            body { margin: 0; background: #111; color: #f7f0e7; font-family: ui-sans-serif, -apple-system, BlinkMacSystemFont, "Hiragino Kaku Gothic ProN", sans-serif; }
            .shell { width: min(900px, calc(100% - 24px)); margin: 0 auto; padding: 24px 0 48px; }
            .panel { background: #191919; border: 1px solid #3f3f3f; border-radius: 18px; padding: 24px; }
            .topbar, .actions { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
            h1 { margin: 0; } form { margin-top: 24px; } label { display: block; margin-bottom: 18px; font-weight: 700; }
            input, select, textarea, button, a { box-sizing: border-box; font: inherit; }
            input, select, textarea { width: 100%; margin-top: 7px; padding: 12px 14px; border: 1px solid #555; border-radius: 12px; background: #0d0d0d; color: #f7f0e7; }
            textarea { min-height: 180px; resize: vertical; line-height: 1.8; }
            .short { min-height: 120px; }
            .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
            .hint { display: block; margin-top: 6px; color: #aaa; font-size: .85rem; font-weight: normal; }
            .primary, .secondary { display: inline-block; border-radius: 999px; padding: 11px 17px; cursor: pointer; text-decoration: none; }
            .primary { border: 0; background: #f7f0e7; color: #111; }
            .secondary { border: 1px solid #555; background: transparent; color: #f7f0e7; }
            .status, .errors { margin: 18px 0; padding: 13px 15px; border-radius: 14px; }
            .status { background: rgba(80, 180, 110, .16); color: #a9e6b8; }
            .errors { background: rgba(180, 60, 50, .18); color: #ffb4aa; }
            @media (max-width: 680px) { .grid { grid-template-columns: 1fr; } }
        </style>
    </head>
    <body>
        <main class="shell">
            <section class="panel">
                <div class="topbar">
                    <h1>{{ $note ? 'ミーティング記録編集 #'.$note->id : 'ミーティング記録作成' }}</h1>
                    <a class="secondary" href="{{ route('admin.meetings.index') }}">一覧へ戻る</a>
                </div>

                @if (session('status')) <div class="status">{{ session('status') }}</div> @endif
                @if ($errors->any())
                    <div class="errors"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                <form method="POST" action="{{ $note ? route('admin.meetings.update', $note) : route('admin.meetings.store') }}">
                    @csrf
                    @if ($note) @method('PUT') @endif

                    <label>仮タイトル
                        <input type="text" name="title" value="{{ old('title', $note?->title) }}" required maxlength="255" placeholder="このPodcastで話したいこと">
                    </label>
                    <div class="grid">
                        <label>ミーティング日
                            <input type="date" name="meeting_date" value="{{ old('meeting_date', $note?->meeting_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
                        </label>
                        <label>進行状況
                            <select name="stage" required>
                                <option value="planning" @selected(old('stage', $note?->stage ?? 'planning') === 'planning')>企画中</option>
                                <option value="recording" @selected(old('stage', $note?->stage) === 'recording')>収録予定</option>
                                <option value="published" @selected(old('stage', $note?->stage) === 'published')>Podcast公開済み</option>
                            </select>
                        </label>
                    </div>
                    <label>参加者
                        <input type="text" name="participants" value="{{ old('participants', $note?->participants) }}" maxlength="500" placeholder="参加者名を区切って入力">
                    </label>
                    <label>話した内容
                        <textarea name="summary" required placeholder="話題、意見、気になったことなど">{{ old('summary', $note?->summary) }}</textarea>
                    </label>
                    <label>決まったこと・次にすること
                        <textarea class="short" name="decisions" placeholder="収録で扱うテーマ、宿題、次回までの準備など">{{ old('decisions', $note?->decisions) }}</textarea>
                    </label>
                    <label>Podcast URL（公開後）
                        <input type="url" name="podcast_url" value="{{ old('podcast_url', $note?->podcast_url) }}" placeholder="https://...">
                    </label>
                    <div class="grid">
                        <label>slug
                            <input type="text" name="slug" value="{{ old('slug', $note?->slug) }}" maxlength="255" placeholder="空欄なら自動生成">
                        </label>
                        <label>公開日時
                            <input type="datetime-local" name="published_at" value="{{ old('published_at', $note?->published_at?->format('Y-m-d\TH:i')) }}">
                        </label>
                    </div>
                    <div class="actions">
                        <button class="secondary" type="submit" name="save_mode" value="draft">下書き保存</button>
                        <button class="primary" type="submit" name="save_mode" value="publish">地下室に公開</button>
                    </div>
                </form>
            </section>
        </main>
    </body>
</html>
