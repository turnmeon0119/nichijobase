<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBasementPostRequest;
use App\Http\Requests\UpdateBasementPostRequest;
use App\Models\BasementPost;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BasementPostController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = BasementPost::query()
            ->where('is_hidden', false)
            ->latest('id')
            ->limit(100)
            ->get(['id', 'name', 'topic', 'body', 'created_at', 'updated_at']);

        return response()->json(['data' => $posts]);
    }

    public function store(StoreBasementPostRequest $request): JsonResponse
    {
        $editToken = Str::random(48);
        $post = BasementPost::query()->create([
            ...$request->validated(),
            'name' => $request->input('name') ?: null,
            'topic' => $request->input('topic') ?: '無題のメモ',
            'created_ip' => $request->ip(),
            'edit_token_hash' => Hash::make($editToken),
        ]);

        return response()->json([
            'data' => [
                ...$post->only(['id', 'name', 'topic', 'body', 'created_at', 'updated_at']),
                'edit_token' => $editToken,
            ],
        ], 201);
    }

    public function update(UpdateBasementPostRequest $request, BasementPost $basementPost): JsonResponse
    {
        if (! $basementPost->edit_token_hash || ! Hash::check((string) $request->input('edit_token'), $basementPost->edit_token_hash)) {
            return response()->json(['message' => 'このメモを編集する権限がありません。'], 403);
        }

        $basementPost->update([
            'name' => $request->input('name') ?: null,
            'topic' => $request->string('topic')->trim()->value(),
            'body' => $request->string('body')->trim()->value(),
        ]);

        return response()->json([
            'data' => $basementPost->only(['id', 'name', 'topic', 'body', 'created_at', 'updated_at']),
        ]);
    }

    public function destroy(BasementPost $basementPost): JsonResponse
    {
        $basementPost->delete();

        return response()->json([], 204);
    }

    public function hide(BasementPost $basementPost): JsonResponse
    {
        $basementPost->update(['is_hidden' => true]);

        return response()->json(['data' => ['id' => $basementPost->id, 'is_hidden' => true]]);
    }

    public function unhide(BasementPost $basementPost): JsonResponse
    {
        $basementPost->update(['is_hidden' => false]);

        return response()->json(['data' => ['id' => $basementPost->id, 'is_hidden' => false]]);
    }
}
