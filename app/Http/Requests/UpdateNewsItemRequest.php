<?php

namespace App\Http\Requests;

use App\Models\NewsItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNewsItemRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->has('slug') && ! $this->filled('slug')) {
            $newsItem = $this->route('newsItem');

            if ($newsItem instanceof NewsItem) {
                $this->merge(['slug' => $newsItem->slug]);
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
        $newsItem = $this->route('newsItem');
        $uniqueSlug = Rule::unique('news_items', 'slug');

        if ($newsItem instanceof NewsItem) {
            $uniqueSlug->ignore($newsItem->id);
        }

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', $uniqueSlug],
            'body' => ['required_without:blocks', 'nullable', 'string'],
            'blocks' => ['nullable', 'array'],
            'blocks.*.id' => ['nullable', 'integer'],
            'blocks.*.type' => ['required_with:blocks', Rule::in(['text', 'image'])],
            'blocks.*.body' => ['nullable', 'string'],
            'blocks.*.image' => ['nullable', 'file', 'mimes:'.config('uploads.image_mimes'), 'max:'.config('uploads.image_max_kilobytes')],
            'blocks.*.image_caption' => ['nullable', 'string', 'max:160'],
            'is_public' => ['sometimes', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'save_mode' => ['nullable', Rule::in(['draft', 'publish', 'save'])],
        ];
    }
}
