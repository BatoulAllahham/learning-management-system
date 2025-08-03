<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class   DeleteLessonPdfRequest extends FormRequest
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
            'lesson_pdf_id' => ['required', 'integer', 'exists:lesson_pdfs,id']
        ];
    }

    public function messages(): array
    {
        return [
            'lesson_pdf_id.required' => 'The Lesson PDF ID is required for the update.',
            'lesson_pdf_id.integer' => 'The Lesson PDF ID must be an integer.',
            'lesson_pdf_id.exists' => 'The specified Lesson PDF does not exist.',
        ];
    }

}
