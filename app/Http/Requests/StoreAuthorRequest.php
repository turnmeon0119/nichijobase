<?php

namespace App\Http\Requests;

use App\Models\Author;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreAuthorRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $slug = Str::slug((string) $this->input('slug'));

        if ($slug === '') {
            $slug = Str::slug((string) $this->input('name'));
        }

        if ($slug === '') {
            $base = 'author-'.now()->format('Ymd-His');
            $slug = $base;
            $suffix = 2;

            while (Author::query()->where('slug', $slug)->exists()) {
                $slug = $base.'-'.$suffix++;
            }
        }

        $sortOrder = $this->filled('sort_order')
            ? (int) $this->input('sort_order')
            : ((int) Author::query()->max('sort_order')) + 1;

        $this->merge([
            'slug' => $slug,
            'sort_order' => $sortOrder,
            'is_active' => $this->has('is_active') ? $this->boolean('is_active') : true,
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
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:authors,slug'],
            'bio' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
