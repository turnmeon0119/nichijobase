<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Author;
use Illuminate\Http\JsonResponse;

class AuthorController extends Controller
{
    public function index(): JsonResponse
    {
        $authors = Author::query()
            ->where('is_active', true)
            ->withCount(['articles' => fn ($query) => $query->published()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return response()->json([
            'data' => $authors->map(fn (Author $author): array => $this->formatAuthor($author))->all(),
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $author = Author::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $articles = $author->articles()
            ->with('boardThread:id,article_id')
            ->withCount('comments')
            ->withMax('comments as latest_comment_at', 'created_at')
            ->published()
            ->orderByDesc('published_at')
            ->get([
                'id', 'author_id', 'title', 'creator_credit', 'slug', 'excerpt', 'image_url', 'image_caption',
                'type', 'published_at', 'like_count', 'empathy_count', 'useful_count',
            ]);

        return response()->json([
            'data' => [
                ...$this->formatAuthor($author),
                'articles' => $articles->map(fn (Article $article): array => [
                    'id' => $article->id,
                    'title' => $article->title,
                    'creator_credit' => $article->creator_credit,
                    'author' => [
                        'id' => $author->id,
                        'name' => $author->name,
                        'slug' => $author->slug,
                    ],
                    'slug' => $article->slug,
                    'excerpt' => $article->excerpt,
                    'image_url' => $article->image_url,
                    'image_caption' => $article->image_caption,
                    'type' => $article->type,
                    'published_at' => $article->published_at,
                    'board_thread_id' => $article->boardThread?->id,
                    'comments_count' => $article->comments_count,
                    'latest_comment_at' => $article->latest_comment_at,
                    'like_count' => $article->like_count,
                    'empathy_count' => $article->empathy_count,
                    'useful_count' => $article->useful_count,
                ])->all(),
            ],
        ]);
    }

    /**
     * @return array{id: int, name: string, slug: string, bio: string|null, articles_count: int}
     */
    private function formatAuthor(Author $author): array
    {
        return [
            'id' => $author->id,
            'name' => $author->name,
            'slug' => $author->slug,
            'bio' => $author->bio,
            'articles_count' => (int) ($author->articles_count ?? $author->articles()->published()->count()),
        ];
    }
}
