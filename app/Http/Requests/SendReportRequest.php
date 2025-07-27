<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class SendReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $currentUser = Auth::user();
        if(!$currentUser)
            return false;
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
            'lesson_id'=>['required','integer','exists:lessons,id'],
            'content'=>'required|string'
        ];
    }

    public function messages(): array
    {
        return [
            'lesson_id.required' => 'The lesson ID is required for the report.',
            'lesson_id.integer' => 'The lesson ID must be an integer.',
            'lesson_id.exists' => 'The specified lesson does not exist.',
            'content.required' => 'The report content cannot be empty.',
            'content.string' => 'The report content must be text.',
        ];
    }
}
