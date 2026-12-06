<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MeetingNote;
use Illuminate\Http\JsonResponse;

class MeetingNoteController extends Controller
{
    public function index(): JsonResponse
    {
        $notes = MeetingNote::query()
            ->published()
            ->orderByDesc('meeting_date')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'data' => $notes->map(fn (MeetingNote $note): array => $this->format($note, false))->all(),
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $note = MeetingNote::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json(['data' => $this->format($note, true)]);
    }

    /**
     * @return array<string, mixed>
     */
    private function format(MeetingNote $note, bool $includeBody): array
    {
        $payload = [
            'id' => $note->id,
            'title' => $note->title,
            'slug' => $note->slug,
            'meeting_date' => $note->meeting_date?->toDateString(),
            'participants' => $note->participants,
            'stage' => $note->stage,
            'podcast_url' => $note->podcast_url,
            'published_at' => $note->published_at,
        ];

        if ($includeBody) {
            $payload['summary'] = $note->summary;
            $payload['decisions'] = $note->decisions;
        }

        return $payload;
    }
}
