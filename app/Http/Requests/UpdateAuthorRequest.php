<?php

namespace App\Http\Requests;

use App\Models\Author;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateAuthorRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $author = $this->route('author');
        $slug = Str::slug((string) $this->input('slug'));

        $this->merge([
            'slug' => $slug !== '' ? $slug : ($author instanceof Author ? $author->slug : ''),
            'is_active' => $this->boolean('is_active'),
        ]);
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
        $author = $this->route('author');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('authors', 'slug')->ignore($author instanceof Author ? $author->id : null),
            ],
            'bio' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
