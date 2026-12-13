<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSkillRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:80'],
            'category' => ['required', 'in:Frontend,Backend,Database,Tools'],
            'level' => ['sometimes', 'in:Beginner,Intermediate,Advanced'],
            'icon' => ['nullable', 'string', 'max:10'],
        ];
    }
}
