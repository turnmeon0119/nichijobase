<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBasementPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'edit_token' => ['required', 'string', 'max:255'],
            'name' => ['nullable', 'string', 'max:80'],
            'topic' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:5000'],
        ];
    }
}
