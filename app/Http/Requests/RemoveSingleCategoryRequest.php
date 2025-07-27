<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RemoveSingleCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id'=>['required','integer',Rule::exists('categories', 'id')]
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'The category ID is required for removal.',
            'category_id.integer' => 'The category ID must be an integer.',
            'category_id.exists' => 'The specified category does not exist.',
        ];
    }
}
