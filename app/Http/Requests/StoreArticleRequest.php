<?php

namespace App\Http\Requests;

use App\Models\Article;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreArticleRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (! $this->filled('slug')) {
            $base = Str::slug((string) $this->input('title')) ?: 'article-'.now()->format('Ymd-His');
            $slug = $base;
            $suffix = 2;

            while (Article::query()->where('slug', $slug)->exists()) {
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
            'creator_credit' => ['nullable', 'string', 'max:255'],
            'author_id' => ['nullable', 'integer', 'exists:authors,id'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:articles,slug'],
            'excerpt' => ['nullable', 'string'],
            'image' => ['nullable', 'file', 'mimes:'.config('uploads.image_mimes'), 'max:'.config('uploads.image_max_kilobytes')],
            'image_caption' => ['nullable', 'string', 'max:160'],
            'body' => ['required_without:blocks', 'nullable', 'string'],
            'blocks' => ['nullable', 'array'],
            'blocks.*.id' => ['nullable', 'integer'],
            'blocks.*.type' => ['required_with:blocks', Rule::in(['text', 'image'])],
            'blocks.*.body' => ['nullable', 'string'],
            'blocks.*.image' => ['nullable', 'file', 'mimes:'.config('uploads.image_mimes'), 'max:'.config('uploads.image_max_kilobytes')],
            'blocks.*.image_caption' => ['nullable', 'string', 'max:160'],
            'type' => ['nullable', Rule::in(['episode', 'editorial'])],
            'published_at' => ['nullable', 'date'],
            'is_public' => ['sometimes', 'boolean'],
            'save_mode' => ['nullable', Rule::in(['draft', 'publish', 'save'])],
        ];
    }
}
