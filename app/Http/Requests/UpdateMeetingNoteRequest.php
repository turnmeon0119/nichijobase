<?php

namespace App\Http\Requests;

use App\Models\MeetingNote;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMeetingNoteRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (! $this->filled('slug')) {
            $meetingNote = $this->meetingNote();

            if ($meetingNote instanceof MeetingNote) {
                $this->merge(['slug' => $meetingNote->slug]);
            }
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $meetingNote = $this->meetingNote();
        $uniqueSlug = Rule::unique('meeting_notes', 'slug');

        if ($meetingNote instanceof MeetingNote) {
            $uniqueSlug->ignore($meetingNote->id);
        }

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', $uniqueSlug],
            'meeting_date' => ['required', 'date'],
            'participants' => ['nullable', 'string', 'max:500'],
            'summary' => ['required', 'string'],
            'decisions' => ['nullable', 'string'],
            'stage' => ['required', Rule::in(['planning', 'recording', 'published'])],
            'podcast_url' => ['nullable', 'url:http,https', 'max:2048'],
            'is_public' => ['sometimes', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'save_mode' => ['nullable', Rule::in(['draft', 'publish', 'save'])],
        ];
    }

    private function meetingNote(): ?MeetingNote
    {
        $meetingNote = $this->route('meetingNote');

        if ($meetingNote instanceof MeetingNote) {
            return $meetingNote;
        }

        $slug = $this->route('slug');

        return is_string($slug)
            ? MeetingNote::query()->where('slug', $slug)->first()
            : null;
    }
}
