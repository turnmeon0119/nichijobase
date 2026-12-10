<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBasementPostRequest;
use App\Models\BasementPost;
use Illuminate\Http\JsonResponse;

class BasementPostController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = BasementPost::query()
            ->where('is_hidden', false)
            ->latest('id')
            ->limit(100)
            ->get(['id', 'name', 'body', 'created_at']);

        return response()->json(['data' => $posts]);
    }

    public function store(StoreBasementPostRequest $request): JsonResponse
    {
        $post = BasementPost::query()->create([
            ...$request->validated(),
            'name' => $request->input('name') ?: null,
            'created_ip' => $request->ip(),
        ]);

        return response()->json([
            'data' => $post->only(['id', 'name', 'body', 'created_at']),
        ], 201);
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
