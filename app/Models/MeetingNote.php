<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MeetingNote extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'meeting_date',
        'participants',
        'summary',
        'decisions',
        'stage',
        'podcast_url',
        'is_public',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'meeting_date' => 'date',
            'is_public' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_public', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
