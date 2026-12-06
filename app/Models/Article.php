<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Article extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'creator_credit',
        'author_id',
        'slug',
        'excerpt',
        'image_url',
        'image_public_id',
        'image_caption',
        'body',
        'type',
        'published_at',
        'is_public',
        'like_count',
        'empathy_count',
        'useful_count',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_public' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_public', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', Carbon::now());
    }

    public function pageViews(): HasMany
    {
        return $this->hasMany(PageView::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ArticleComment::class);
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(ArticleBlock::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function boardThread(): HasOne
    {
        return $this->hasOne(BoardThread::class);
    }
}
