<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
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
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:120'],
            'category' => ['sometimes', 'required', 'string', 'max:80'],
            'summary' => ['sometimes', 'nullable', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string', 'max:3000'],
            'image_url' => ['sometimes', 'nullable', 'url:http,https', 'max:2048'],
            'repository_url' => ['sometimes', 'nullable', 'url:http,https', 'max:2048'],
            'demo_url' => ['sometimes', 'nullable', 'url:http,https', 'max:2048'],
            'github_url' => ['sometimes', 'nullable', 'url:http,https', 'max:2048'],
            'tech_stack' => ['sometimes', 'required', 'array', 'min:1', 'max:10'],
            'tech_stack.*' => ['required', 'string', 'max:40'],
            'skills' => ['sometimes', 'array', 'max:20'],
            'skills.*' => ['integer', 'distinct', 'exists:skills,id'],
            'is_published' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
        ];
    }
}
