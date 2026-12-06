<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMeetingNoteRequest;
use App\Http\Requests\UpdateMeetingNoteRequest;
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

    public function store(StoreMeetingNoteRequest $request): JsonResponse
    {
        $validated = $this->publicPayload($request->validated());
        $note = MeetingNote::query()->create($validated);

        return response()->json(['data' => $this->format($note, true)], 201);
    }

    public function update(UpdateMeetingNoteRequest $request, string $slug): JsonResponse
    {
        $note = MeetingNote::query()->where('slug', $slug)->firstOrFail();
        $note->update($this->publicPayload($request->validated(), $note));

        return response()->json(['data' => $this->format($note->fresh(), true)]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function publicPayload(array $validated, ?MeetingNote $note = null): array
    {
        unset($validated['save_mode']);
        $validated['is_public'] = true;
        $validated['published_at'] = $note?->published_at ?? now();

        return $validated;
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
