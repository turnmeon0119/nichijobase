<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAuthorRequest;
use App\Http\Requests\UpdateAuthorRequest;
use App\Models\Author;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminAuthorPageController extends Controller
{
    public function index(): View
    {
        return view('admin.authors.index', [
            'authors' => Author::query()
                ->withCount('articles')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.authors.form', [
            'author' => null,
            'nextSortOrder' => ((int) Author::query()->max('sort_order')) + 1,
        ]);
    }

    public function store(StoreAuthorRequest $request): RedirectResponse
    {
        $author = Author::query()->create($request->validated());

        return redirect()
            ->route('admin.authors.edit', $author)
            ->with('status', '投稿者を追加しました。記事編集画面を再読み込みすると選択できます。');
    }

    public function quickStore(StoreAuthorRequest $request): JsonResponse
    {
        $author = Author::query()->create($request->validated());

        return response()->json([
            'message' => '投稿者を追加しました。',
            'author' => [
                'id' => $author->id,
                'name' => $author->name,
                'slug' => $author->slug,
            ],
        ], 201);
    }

    public function edit(Author $author): View
    {
        return view('admin.authors.form', [
            'author' => $author,
            'nextSortOrder' => null,
        ]);
    }

    public function update(UpdateAuthorRequest $request, Author $author): RedirectResponse
    {
        $author->update($request->validated());

        return redirect()
            ->route('admin.authors.edit', $author)
            ->with('status', '投稿者情報を更新しました。');
    }
}
