<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateLessonPdfRequest extends FormRequest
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
            'lesson_pdf_id' => ['required', 'integer', 'exists:lesson_pdfs,id'],
            'title' => 'sometimes|string|max:255',
            'pdf_url' => 'sometimes|string|url|max:2048',
            'image_pdf_url' => 'sometimes|nullable|string|url|max:2048',
        ];
    }
    public function messages(): array
    {
        return [
            'lesson_pdf_id.required' => 'The Lesson PDF ID is required for the update.',
            'lesson_pdf_id.integer' => 'The Lesson PDF ID must be an integer.',
            'lesson_pdf_id.exists' => 'The specified Lesson PDF does not exist.',
            'title.string' => 'The PDF title must be text.',
            'title.max' => 'The PDF title may not be longer than :max characters.',
            'pdf_url.string' => 'The PDF URL must be a string.',
            'pdf_url.url' => 'The PDF URL must be a valid link.',
            'image_pdf_url.string' => 'The image URL must be a string.',
            'image_pdf_url.url' => 'The image URL must be a valid link.',
        ];
    }
}
