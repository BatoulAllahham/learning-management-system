<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ListLessonPdfsRequest extends FormRequest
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
            'lesson_id'=>['required','integer','exists:lessons,id']
        ];
    }
    public function messages(): array
    {
        return [
            'lesson_id.required' => 'The lesson ID is required.',
            'lesson_id.integer' => 'The lesson ID must be an integer.',
            'lesson_id.exists' => 'The specified lesson does not exist.',
        ];
    }
}
