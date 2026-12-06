<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use App\Services\CloudinaryImageService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct(private readonly CloudinaryImageService $images) {}

    private function formatArticle(Article $article): array
    {
        $article->loadMissing('author');

        return [
            'id' => $article->id,
            'title' => $article->title,
            'creator_credit' => $article->creator_credit,
            'author' => $this->formatAuthor($article),
            'slug' => $article->slug,
            'image_url' => $article->image_url,
            'image_caption' => $article->image_caption,
            'body' => $article->body,
            'excerpt' => $article->excerpt,
            'type' => $article->type,
            'published_at' => $article->published_at,
            'is_public' => $article->is_public,
            'blocks' => $article->relationLoaded('blocks')
                ? $article->blocks->map(fn ($block): array => [
                    'id' => $block->id,
                    'type' => $block->type,
                    'body' => $block->body,
                    'image_url' => $block->image_url,
                    'image_caption' => $block->image_caption,
                    'sort_order' => $block->sort_order,
                ])->all()
                : [],
        ];
    }

    public function store(StoreArticleRequest $request): JsonResponse
    {
        $validated = $request->validated();
        unset($validated['image'], $validated['blocks']);

        if ($request->hasFile('image')) {
            $validated = [
                ...$validated,
                ...$this->images->upload($request->file('image'), 'nichijobase/articles'),
            ];
        }

        $article = Article::query()->create([
            ...$validated,
            'is_public' => $request->boolean('is_public', true),
        ]);

        return response()->json([
            'data' => $this->formatArticle($article),
        ], 201);
    }

    public function update(UpdateArticleRequest $request, string $slug): JsonResponse
    {
        $article = Article::query()->where('slug', $slug)->firstOrFail();

        $validated = $request->validated();
        unset($validated['image'], $validated['blocks']);

        if ($request->hasFile('image')) {
            $this->images->delete($article->image_public_id);
            $validated = [
                ...$validated,
                ...$this->images->upload($request->file('image'), 'nichijobase/articles'),
            ];
        }

        $article->fill($validated);

        if ($request->has('is_public')) {
            $article->is_public = $request->boolean('is_public');
        }

        $article->save();

        return response()->json([
            'data' => $this->formatArticle($article->fresh()),
        ]);
    }

    public function destroy(string $slug): JsonResponse
    {
        $article = Article::query()->where('slug', $slug)->firstOrFail();
        $article->delete();

        return response()->json([], 204);
    }

    public function destroyById(Article $article): JsonResponse
    {
        $article->delete();

        return response()->json([], 204);
    }

    public function index(Request $request): JsonResponse
    {
        $query = Article::query()
            ->with('author:id,name,slug')
            ->with('boardThread:id,article_id')
            ->withCount('comments')
            ->withMax('comments as latest_comment_at', 'created_at')
            ->published();

        $keyword = trim((string) $request->query('q', ''));

        if ($keyword !== '') {
            $query->where(function (Builder $builder) use ($keyword): void {
                $builder
                    ->where('title', 'like', "%{$keyword}%")
                    ->orWhere('excerpt', 'like', "%{$keyword}%")
                    ->orWhere('body', 'like', "%{$keyword}%");
            });
        }

        $query->orderByDesc('published_at');

        $columns = [
            'id', 'title', 'creator_credit', 'author_id', 'slug', 'excerpt', 'image_url', 'image_caption', 'type', 'published_at',
            'like_count', 'empathy_count', 'useful_count',
        ];

        if ($request->has('page') || $request->has('per_page')) {
            $perPage = min(max((int) $request->integer('per_page', 12), 1), 30);
            $paginator = $query->paginate($perPage, $columns);

            return response()->json([
                'data' => $paginator->getCollection()->map(fn (Article $article): array => $this->formatArticleListItem($article))->all(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ]);
        }

        $articles = $query->get($columns);

        return response()->json([
            'data' => $articles->map(fn (Article $article): array => $this->formatArticleListItem($article))->all(),
        ]);
    }

    private function formatArticleListItem(Article $article): array
    {
        return [
            'id' => $article->id,
            'title' => $article->title,
            'creator_credit' => $article->creator_credit,
            'author' => $this->formatAuthor($article),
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
        ];
    }

    public function show(string $slug): JsonResponse
    {
        $article = Article::query()
            ->with(['author:id,name,slug', 'blocks'])
            ->withCount('comments')
            ->withMax('comments as latest_comment_at', 'created_at')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $article->pageViews()->create();

        return response()->json([
            'data' => [
                'id' => $article->id,
                'title' => $article->title,
                'creator_credit' => $article->creator_credit,
                'author' => $this->formatAuthor($article),
                'slug' => $article->slug,
                'body' => $article->body,
                'excerpt' => $article->excerpt,
                'image_url' => $article->image_url,
                'image_caption' => $article->image_caption,
                'type' => $article->type,
                'published_at' => $article->published_at,
                'view_count' => $article->pageViews()->count(),
                'board_thread_id' => $article->boardThread?->id,
                'comments_count' => $article->comments_count,
                'latest_comment_at' => $article->latest_comment_at,
                'like_count' => $article->like_count,
                'empathy_count' => $article->empathy_count,
                'useful_count' => $article->useful_count,
                'blocks' => $this->formatArticle($article)['blocks'],
            ],
        ]);
    }

    /**
     * @return array{id: int, name: string, slug: string}|null
     */
    private function formatAuthor(Article $article): ?array
    {
        if (! $article->author) {
            return null;
        }

        return [
            'id' => $article->author->id,
            'name' => $article->author->name,
            'slug' => $article->author->slug,
        ];
    }
}
