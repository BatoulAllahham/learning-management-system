<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class AddPdfRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        return $currentUser && $currentUser->role === 'teacher' ;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'lesson_id' => ['required', 'integer', 'exists:lessons,id'],
            'title' => 'required|string|max:255',
            'pdf_url' => 'required|string|url|max:2048',
            'image_pdf_url' => 'nullable|string|url|max:2048',
        ];
    }


    public function messages(): array
    {
        return [
            'lesson_id.required' => 'The lesson ID is required.',
            'lesson_id.integer' => 'The lesson ID must be an integer.',
            'lesson_id.exists' => 'The specified lesson does not exist.',
            'title.required' => 'The PDF title is required.',
            'title.string' => 'The PDF title must be text.',
            'title.max' => 'The PDF title may not be longer than :max characters.',
            'pdf_url.required' => 'The PDF URL is required.',
            'pdf_url.string' => 'The PDF URL must be a string.',
            'pdf_url.url' => 'The PDF URL must be a valid link.',
            'image_pdf_url.string' => 'The image URL must be a string.',
            'image_pdf_url.url' => 'The image URL must be a valid link.',
        ];
    }
}
