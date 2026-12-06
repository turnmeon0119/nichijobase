<?php

namespace App\Http\Requests;

use App\Models\NewsItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreNewsItemRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (! $this->filled('slug')) {
            $base = Str::slug((string) $this->input('title')) ?: 'news-'.now()->format('Ymd-His');
            $slug = $base;
            $suffix = 2;

            while (NewsItem::query()->where('slug', $slug)->exists()) {
                $slug = $base.'-'.$suffix++;
            }

            $this->merge(['slug' => $slug]);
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
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:news_items,slug'],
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
