<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $article ? '記事編集' : '記事作成' }} | 日常BASE</title>
        <style>
            * {
                box-sizing: border-box;
            }
            body {
                margin: 0;
                background: #f7f7f8;
                color: #171717;
                font-family: ui-sans-serif, -apple-system, BlinkMacSystemFont, "Hiragino Kaku Gothic ProN", sans-serif;
            }
            .shell {
                width: min(880px, calc(100% - 24px));
                margin: 0 auto;
                padding: 24px 0 48px;
            }
            .panel {
                padding: 24px;
                border: 1px solid #e4e4e7;
                border-radius: 16px;
                background: #fff;
                box-shadow: 0 10px 30px rgba(24, 24, 27, 0.06);
            }
            .topbar, .actions, .grid {
                display: flex;
                gap: 14px;
                flex-wrap: wrap;
            }
            .topbar {
                align-items: center;
                justify-content: space-between;
                margin-bottom: 24px;
            }
            .grid > label {
                flex: 1 1 260px;
            }
            h1 {
                margin: 0;
                font-size: 2rem;
            }
            label {
                display: block;
                margin-bottom: 18px;
                font-weight: bold;
            }
            input, select, textarea, button, a {
                font: inherit;
            }
            input[type="text"], input[type="datetime-local"], select, textarea {
                display: block;
                width: 100%;
                margin-top: 8px;
                padding: 12px 14px;
                border: 1px solid #d4d4d8;
                border-radius: 12px;
                background: #fff;
                color: #171717;
            }
            textarea {
                min-height: 110px;
                resize: vertical;
                line-height: 1.7;
            }
            textarea.body {
                min-height: 320px;
            }
            .checkbox {
                display: flex;
                align-items: center;
                gap: 10px;
                font-weight: normal;
            }
            .primary, .secondary {
                display: inline-block;
                padding: 11px 17px;
                border-radius: 999px;
                cursor: pointer;
                text-decoration: none;
            }
            .primary {
                border: 0;
                background: #171717;
                color: #fff;
            }
            .secondary {
                border: 1px solid #d4d4d8;
                background: #fff;
                color: #171717;
            }
            .status, .errors {
                margin-bottom: 18px;
                padding: 13px 15px;
                border-radius: 14px;
            }
            .status {
                background: rgba(38, 92, 52, 0.12);
                color: #265c34;
            }
            .errors {
                background: rgba(140, 29, 24, 0.1);
                color: #8c1d18;
            }
            .errors ul {
                margin: 0;
                padding-left: 20px;
            }
            .hint {
                display: block;
                margin-top: 6px;
                color: #52525b;
                font-size: 0.85rem;
                font-weight: normal;
            }
            .author-tools {
                display: block;
                margin-top: 10px;
            }
            .author-quick-add {
                display: none;
                margin-top: 12px;
                padding: 16px;
                border: 1px solid #d4d4d8;
                border-radius: 14px;
                background: #fafafa;
            }
            .author-quick-add.is-open {
                display: block;
            }
            .author-quick-add .grid {
                align-items: flex-end;
            }
            .author-quick-add label {
                margin-bottom: 0;
            }
            .author-quick-add-status {
                margin: 10px 0 0;
                color: #265c34;
                font-size: 0.9rem;
                font-weight: normal;
            }
            .author-quick-add-status.is-error {
                color: #8c1d18;
            }
            .save-note {
                margin: 6px 0 18px;
                padding: 14px 16px;
                border: 1px solid #e4e4e7;
                border-radius: 14px;
                background: #fafafa;
                color: #52525b;
                line-height: 1.7;
            }
            .preview {
                width: min(100%, 520px);
                margin-top: 10px;
                border: 1px solid #e4e4e7;
                border-radius: 16px;
                overflow: hidden;
                background: #f4f4f5;
            }
            .preview img {
                display: block;
                width: 100%;
                height: auto;
            }
            .block-editor {
                margin: 22px 0;
                padding: 0;
                border: 1px solid #e4e4e7;
                border-radius: 18px;
                overflow: hidden;
                background: #fff;
            }
            .block-editor-title {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 14px;
                padding: 18px 18px 14px;
                border-bottom: 1px solid #e4e4e7;
                background: #fafafa;
            }
            .block-editor-title h2 {
                margin: 0;
                font-size: 1.15rem;
            }
            .block-toolbar {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
            }
            .article-canvas {
                min-height: 420px;
                padding: 22px;
                background:
                    linear-gradient(rgba(24, 24, 27, 0.035) 1px, transparent 1px),
                    #fff;
                background-size: 100% 34px;
            }
            .content-block {
                position: relative;
                margin: 0;
                padding: 6px 42px 6px 0;
                border: 0;
                background: transparent;
            }
            .content-block + .content-block {
                margin-top: 14px;
            }
            .block-head {
                position: absolute;
                top: 4px;
                right: 0;
                margin: 0;
            }
            .block-kicker {
                position: absolute;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                border: 0;
            }
            .remove-block {
                border: 1px solid #e4e4e7;
                background: #fff;
                color: #52525b;
                border-radius: 999px;
                padding: 5px 9px;
                cursor: pointer;
                font-size: 0.82rem;
                opacity: 0;
                transition: opacity 0.15s ease;
            }
            .content-block:hover .remove-block,
            .content-block:focus-within .remove-block {
                opacity: 1;
            }
            .block-image-input {
                width: 100%;
            }
            .block-preview {
                width: min(100%, 620px);
                margin: 10px auto 12px;
                overflow: hidden;
                border: 1px solid #e4e4e7;
                border-radius: 14px;
                background: #f4f4f5;
            }
            .block-preview img {
                display: block;
                width: 100%;
                max-height: 420px;
                object-fit: contain;
            }
            .block-preview.is-empty {
                display: none;
            }
            .inline-label {
                margin: 0;
                font-weight: normal;
            }
            .inline-label-title {
                display: none;
            }
            .canvas-textarea {
                min-height: 170px;
                margin: 0;
                padding: 4px 0;
                border: 0;
                border-radius: 0;
                background: transparent;
                font-size: 1.02rem;
                line-height: 1.9;
                outline: none;
            }
            .canvas-textarea:focus {
                box-shadow: none;
            }
            .image-upload-row {
                width: min(100%, 620px);
                margin: 0 auto;
                padding: 14px;
                border: 1px dashed #d4d4d8;
                border-radius: 14px;
                background: rgba(250, 250, 250, 0.9);
            }
            .caption-input {
                width: min(100%, 620px) !important;
                margin: 10px auto 0 !important;
                border: 0 !important;
                border-bottom: 1px solid #d4d4d8 !important;
                border-radius: 0 !important;
                text-align: center;
                background: transparent !important;
                color: #52525b !important;
            }
        </style>
    </head>
    <body>
        <main class="shell">
            <section class="panel">
                <div class="topbar">
                    <h1>{{ $article ? '記事編集 #'.$article->id : '記事作成' }}</h1>
                    <div class="actions">
                        <a class="secondary" href="{{ route('admin.dashboard') }}">管理トップへ</a>
                        <a class="secondary" href="{{ route('admin.articles.index') }}">記事一覧へ戻る</a>
                        @if ($article)
                            <a class="secondary" href="{{ config('app.front_url', 'http://localhost:3000').'/articles/'.$article->slug }}" target="_blank" rel="noreferrer">公開ページを確認</a>
                        @endif
                    </div>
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

                @php
                    $oldBlocks = old('blocks');
                    $articleBlocks = $article?->blocks ?? collect();
                    $blocks = collect($oldBlocks ?? $articleBlocks)->values();

                    if ($blocks->isEmpty()) {
                        $blocks = collect([
                            [
                                'type' => 'text',
                                'body' => old('body', $article?->body),
                            ],
                        ]);
                    }
                @endphp

                <form
                    method="POST"
                    action="{{ $article ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @if ($article)
                        @method('PUT')
                    @endif

                    <label>
                        タイトル
                        <input type="text" name="title" value="{{ old('title', $article?->title) }}" maxlength="255" required>
                    </label>

                    <label>
                        投稿者
                        <select id="article-author" name="author_id">
                            <option value="">選択してください</option>
                            @foreach ($authors as $author)
                                <option value="{{ $author->id }}" @selected((string) old('author_id', $article?->author_id) === (string) $author->id)>{{ $author->name }}</option>
                            @endforeach
                        </select>
                        <span class="hint">公開ページでは「by 投稿者名」と表示され、投稿者別の記事一覧へリンクします。</span>
                        <span class="author-tools">
                            <button class="secondary" type="button" data-toggle-author-add>＋ 新しい投稿者を追加</button>
                        </span>
                    </label>

                    <section class="author-quick-add" data-author-add-panel aria-label="新しい投稿者を追加">
                        <div class="grid">
                            <label>
                                新しい投稿者名
                                <input id="new-author-name" type="text" maxlength="255" placeholder="例：新しい投稿者">
                            </label>
                            <label>
                                URL用ID（任意）
                                <input id="new-author-slug" type="text" maxlength="255" placeholder="例：new-author">
                                <span class="hint">空欄なら自動作成します。</span>
                            </label>
                        </div>
                        <div class="actions">
                            <button class="primary" type="button" data-create-author>登録して選択</button>
                            <button class="secondary" type="button" data-cancel-author-add>閉じる</button>
                        </div>
                        <p class="author-quick-add-status" data-author-add-status aria-live="polite"></p>
                    </section>

                    @if ($article)
                        <p class="hint">記事URL：<code>{{ $article->slug }}</code></p>
                    @endif

                    <label>
                        アイキャッチ画像
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/heic,image/heif,.heic,.heif">
                        <span class="hint">JPEG / PNG / WebP / HEIC / HEIF、10MBまで。iPhoneの写真もアップロードできます。</span>
                        @if ($article?->image_url)
                            <div class="preview">
                                <img src="{{ $article->image_url }}" alt="">
                            </div>
                        @endif
                    </label>

                    <label>
                        画像キャプション
                        <input type="text" name="image_caption" value="{{ old('image_caption', $article?->image_caption) }}" maxlength="160">
                        <span class="hint">記事詳細で画像の下に小さく表示されます。撮影者・場所・補足メモなどに使えます。</span>
                    </label>

                    <section class="block-editor" aria-label="記事本文ブロック">
                        <div class="block-editor-title">
                            <div>
                                <h2>記事本文</h2>
                                <span class="hint">NOTEのように、テキストと画像を上から順番に並べられます。画像にはキャプションも付けられます。</span>
                            </div>
                            <div class="block-toolbar">
                                <button class="secondary" type="button" data-add-block="text">テキストを追加</button>
                                <button class="secondary" type="button" data-add-block="image">画像を追加</button>
                            </div>
                        </div>

                        <div id="article-blocks" class="article-canvas">
                            @foreach ($blocks as $index => $block)
                                @php
                                    $isArray = is_array($block);
                                    $blockType = $isArray ? ($block['type'] ?? 'text') : $block->type;
                                    $blockId = $isArray ? ($block['id'] ?? null) : $block->id;
                                    $blockBody = $isArray ? ($block['body'] ?? '') : $block->body;
                                    $blockImageUrl = $isArray ? ($block['image_url'] ?? null) : $block->image_url;
                                    $blockImageCaption = $isArray ? ($block['image_caption'] ?? '') : $block->image_caption;
                                @endphp

                                <div class="content-block" data-block>
                                    <div class="block-head">
                                        <strong class="block-kicker">{{ $blockType === 'image' ? 'Image block' : 'Text block' }}</strong>
                                        <button class="remove-block" type="button" data-remove-block>削除</button>
                                    </div>
                                    @if ($blockId)
                                        <input type="hidden" name="blocks[{{ $index }}][id]" value="{{ $blockId }}">
                                    @endif
                                    <input type="hidden" name="blocks[{{ $index }}][type]" value="{{ $blockType }}">

                                    @if ($blockType === 'image')
                                        <div class="block-preview {{ $blockImageUrl ? '' : 'is-empty' }}" data-image-preview>
                                            <img src="{{ $blockImageUrl ?? '' }}" alt="">
                                        </div>
                                        <label>
                                            画像
                                            <input class="block-image-input" type="file" name="blocks[{{ $index }}][image]" accept="image/jpeg,image/png,image/webp,image/heic,image/heif,.heic,.heif">
                                            <span class="hint">差し替える場合だけ選択してください。JPEG / PNG / WebP / HEIC / HEIF、10MBまで。</span>
                                        </label>
                                        <label class="inline-label">
                                            <span class="inline-label-title">画像下の説明</span>
                                            <input class="caption-input" type="text" name="blocks[{{ $index }}][image_caption]" value="{{ $blockImageCaption }}" maxlength="160" placeholder="画像下の説明">
                                        </label>
                                    @else
                                        <label class="inline-label">
                                            <span class="inline-label-title">テキスト</span>
                                            <textarea class="canvas-textarea" name="blocks[{{ $index }}][body]" placeholder="本文を書く">{{ $blockBody }}</textarea>
                                        </label>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <div class="grid">
                        <label>
                            記事種別
                            <select name="type">
                                <option value="">未設定</option>
                                <option value="episode" @selected(old('type', $article?->type) === 'episode')>エピソード補足</option>
                                <option value="editorial" @selected(old('type', $article?->type) === 'editorial')>編集記事</option>
                            </select>
                        </label>

                        <label>
                            公開日時
                            <input
                                type="datetime-local"
                                name="published_at"
                                value="{{ old('published_at', $article?->published_at?->format('Y-m-d\TH:i')) }}"
                            >
                            <span class="hint">未来日時を指定すると公開予約になります。</span>
                        </label>
                    </div>

                    <input type="hidden" name="is_public" value="0">
                    <div class="save-note">
                        下書き保存すると公開ページには表示されません。公開して保存すると公開対象になります。
                        公開日時が空の場合は、今すぐ公開として保存します。
                    </div>

                    <div class="actions">
                        <button class="secondary" type="submit" name="save_mode" value="draft">下書き保存</button>
                        <button class="primary" type="submit" name="save_mode" value="publish">公開して保存</button>
                        <a class="secondary" href="{{ route('admin.articles.index') }}">キャンセル</a>
                    </div>
                </form>
            </section>
        </main>

        <template id="text-block-template">
            <div class="content-block" data-block>
                <div class="block-head">
                    <strong class="block-kicker">Text block</strong>
                    <button class="remove-block" type="button" data-remove-block>削除</button>
                </div>
                <input type="hidden" name="blocks[__INDEX__][type]" value="text">
                <label class="inline-label">
                    <span class="inline-label-title">テキスト</span>
                    <textarea class="canvas-textarea" name="blocks[__INDEX__][body]" placeholder="続きを書く"></textarea>
                </label>
            </div>
        </template>

        <template id="image-block-template">
            <div class="content-block" data-block>
                <div class="block-head">
                    <strong class="block-kicker">Image block</strong>
                    <button class="remove-block" type="button" data-remove-block>削除</button>
                </div>
                <input type="hidden" name="blocks[__INDEX__][type]" value="image">
                <div class="block-preview is-empty" data-image-preview>
                    <img src="" alt="">
                </div>
                <label class="image-upload-row">
                    画像
                    <input class="block-image-input" type="file" name="blocks[__INDEX__][image]" accept="image/jpeg,image/png,image/webp,image/heic,image/heif,.heic,.heif">
                    <span class="hint">JPEG / PNG / WebP / HEIC / HEIF、10MBまで。</span>
                </label>
                <label class="inline-label">
                    <span class="inline-label-title">画像下の説明</span>
                    <input class="caption-input" type="text" name="blocks[__INDEX__][image_caption]" maxlength="160" placeholder="画像下の説明">
                </label>
            </div>
        </template>

        @include('shared.image-upload-limits')

        <script>
            const authorSelect = document.getElementById('article-author');
            const authorPanel = document.querySelector('[data-author-add-panel]');
            const authorNameInput = document.getElementById('new-author-name');
            const authorSlugInput = document.getElementById('new-author-slug');
            const authorStatus = document.querySelector('[data-author-add-status]');
            const createAuthorButton = document.querySelector('[data-create-author]');

            document.querySelector('[data-toggle-author-add]')?.addEventListener('click', () => {
                authorPanel?.classList.toggle('is-open');
                authorNameInput?.focus();
            });

            document.querySelector('[data-cancel-author-add]')?.addEventListener('click', () => {
                authorPanel?.classList.remove('is-open');
                authorStatus.textContent = '';
            });

            createAuthorButton?.addEventListener('click', async () => {
                const name = authorNameInput.value.trim();

                if (name === '') {
                    authorStatus.textContent = '投稿者名を入力してください。';
                    authorStatus.classList.add('is-error');
                    authorNameInput.focus();
                    return;
                }

                createAuthorButton.disabled = true;
                authorStatus.textContent = '登録しています…';
                authorStatus.classList.remove('is-error');

                try {
                    const response = await fetch(@json(route('admin.authors.quick-store', [], false)), {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        },
                        body: JSON.stringify({
                            name,
                            slug: authorSlugInput.value.trim(),
                        }),
                    });
                    const payload = await response.json();

                    if (!response.ok) {
                        const message = Object.values(payload.errors ?? {}).flat()[0]
                            ?? payload.message
                            ?? '投稿者を登録できませんでした。';
                        throw new Error(message);
                    }

                    const option = new Option(payload.author.name, String(payload.author.id), true, true);
                    authorSelect.add(option);
                    authorNameInput.value = '';
                    authorSlugInput.value = '';
                    authorStatus.textContent = '投稿者を登録し、選択しました。';
                    authorPanel.classList.remove('is-open');
                } catch (error) {
                    authorStatus.textContent = error.message;
                    authorStatus.classList.add('is-error');
                } finally {
                    createAuthorButton.disabled = false;
                }
            });

            [authorNameInput, authorSlugInput].forEach((input) => {
                input?.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        createAuthorButton?.click();
                    }
                });
            });

            const blocksRoot = document.getElementById('article-blocks');
            let blockIndex = {{ $blocks->count() }};
            let activeBlock = null;

            document.addEventListener('focusin', (event) => {
                const block = event.target.closest('[data-block]');

                if (block) {
                    activeBlock = block;
                }
            });

            document.querySelectorAll('[data-add-block]').forEach((button) => {
                button.addEventListener('click', () => {
                    const type = button.getAttribute('data-add-block');
                    const inserted = appendBlock(type, activeBlock);

                    if (type === 'image') {
                        appendBlock('text', inserted);
                    }
                });
            });

            function appendBlock(type, afterBlock = null) {
                const template = document.getElementById(`${type}-block-template`);
                const html = template.innerHTML.replaceAll('__INDEX__', String(blockIndex++));
                const reference = afterBlock && afterBlock.parentElement === blocksRoot
                    ? afterBlock
                    : blocksRoot.lastElementChild;

                if (reference) {
                    reference.insertAdjacentHTML('afterend', html);
                    return reference.nextElementSibling;
                }

                blocksRoot.insertAdjacentHTML('beforeend', html);
                return blocksRoot.lastElementChild;
            }

            document.addEventListener('click', (event) => {
                const button = event.target.closest('[data-remove-block]');

                if (!button) {
                    return;
                }

                const block = button.closest('[data-block]');
                const currentBlocks = blocksRoot.querySelectorAll('[data-block]');

                if (currentBlocks.length <= 1) {
                    block.querySelectorAll('textarea, input[type="text"], input[type="file"]').forEach((input) => {
                        input.value = '';
                    });
                    return;
                }

                block.remove();
            });

            document.addEventListener('change', (event) => {
                const input = event.target.closest('.block-image-input');

                if (!input || !input.files || input.files.length === 0) {
                    return;
                }

                const block = input.closest('[data-block]');
                const preview = block?.querySelector('[data-image-preview]');
                const image = preview?.querySelector('img');

                if (!preview || !image) {
                    return;
                }

                image.src = URL.createObjectURL(input.files[0]);
                preview.classList.remove('is-empty');
            });
        </script>
    </body>
</html>
