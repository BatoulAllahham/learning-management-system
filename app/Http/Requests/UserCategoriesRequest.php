<?php

namespace App\Http\Requests;

use App\Models\User; // Keep this import for clarity if you refer to User model
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth; // <--- IMPORTANT: Import the Auth facade
use Illuminate\Validation\Rule;

class UserCategoriesRequest extends FormRequest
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
            'category_ids' => 'required|array',
            'category_ids.*' => ['integer', Rule::exists('categories', 'id')],
        ];
    }

    public function messages(): array
    {
        return [

            'category_ids.required' => 'Please select at least one category.',
            'category_ids.array' => 'Categories must be provided as an array.',
            'category_ids.*.integer' => 'Each category ID must be an integer.',
            'category_ids.*.exists' => 'One or more selected categories do not exist.',
        ];
    }
}
