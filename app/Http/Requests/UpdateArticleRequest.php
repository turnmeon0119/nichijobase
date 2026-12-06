<?php

namespace App\Http\Requests;

use App\Models\Article;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateArticleRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->has('slug') && ! $this->filled('slug')) {
            $article = $this->route('article');
            $currentSlug = $article instanceof Article
                ? $article->slug
                : (string) $this->route('slug');

            if ($currentSlug !== '') {
                $this->merge(['slug' => $currentSlug]);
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
        $article = $this->route('article');
        $currentSlug = (string) $this->route('slug');
        $uniqueSlug = Rule::unique('articles', 'slug');

        if ($article instanceof Article) {
            $uniqueSlug->ignore($article->id);
        } elseif ($currentSlug !== '') {
            $uniqueSlug->ignore($currentSlug, 'slug');
        }

        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'creator_credit' => ['nullable', 'string', 'max:255'],
            'author_id' => ['nullable', 'integer', 'exists:authors,id'],
            'slug' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                'alpha_dash',
                $uniqueSlug,
            ],
            'excerpt' => ['nullable', 'string'],
            'image' => ['nullable', 'file', 'mimes:'.config('uploads.image_mimes'), 'max:'.config('uploads.image_max_kilobytes')],
            'image_caption' => ['nullable', 'string', 'max:160'],
            'body' => ['nullable', 'string'],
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
