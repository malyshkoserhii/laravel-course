<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|min:2',
            'body' => ['required', 'string', 'min:2'],
            // 'tags' => 'array',
            // 'tags.*' => 'string|min:2'
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The title is required.',
            'title.string' => 'The title must be a valid string.',
            'title.min' => 'The title must be at least :min characters.',
            'body.required' => 'The body field is required.',
            'body.string' => 'The body must be a string.',
            'body.min' => 'The body must be at least :min characters.',
            // 'tags.*.string' => 'Each tag must be a string.',
            // 'tags.*.min' => 'Each tag must be at least :min characters.',
        ];
    }
}
