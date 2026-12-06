<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMeetingNoteRequest;
use App\Http\Requests\UpdateMeetingNoteRequest;
use App\Models\MeetingNote;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminMeetingNotePageController extends Controller
{
    public function index(): View
    {
        return view('admin.meetings.index', [
            'notes' => MeetingNote::query()
                ->orderByDesc('meeting_date')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.meetings.form', ['note' => null]);
    }

    public function store(StoreMeetingNoteRequest $request): RedirectResponse
    {
        $validated = $this->publicationPayload($request->validated(), (string) $request->input('save_mode', 'save'));
        $note = MeetingNote::query()->create($validated);

        return redirect()
            ->route('admin.meetings.edit', $note)
            ->with('status', 'ミーティング記録を作成しました。');
    }

    public function edit(MeetingNote $meetingNote): View
    {
        return view('admin.meetings.form', ['note' => $meetingNote]);
    }

    public function update(UpdateMeetingNoteRequest $request, MeetingNote $meetingNote): RedirectResponse
    {
        $validated = $this->publicationPayload($request->validated(), (string) $request->input('save_mode', 'save'));
        $meetingNote->update($validated);

        return redirect()
            ->route('admin.meetings.edit', $meetingNote)
            ->with('status', 'ミーティング記録を更新しました。');
    }

    public function destroy(MeetingNote $meetingNote): RedirectResponse
    {
        $meetingNote->delete();

        return redirect()
            ->route('admin.meetings.index')
            ->with('status', 'ミーティング記録を削除しました。');
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function publicationPayload(array $validated, string $saveMode): array
    {
        unset($validated['save_mode']);

        if ($saveMode === 'draft') {
            $validated['is_public'] = false;
        } elseif ($saveMode === 'publish') {
            $validated['is_public'] = true;
            $validated['published_at'] ??= now();
        } else {
            $validated['is_public'] = (bool) ($validated['is_public'] ?? false);
        }

        return $validated;
    }
}
