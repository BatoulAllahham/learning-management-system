<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class AddPdfRequest extends FormRequest
{
    /**
     * Only teachers are allowed to upload PDFs.
     */
    public function authorize(): bool
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        return $currentUser && $currentUser->role === 'teacher';
    }

    /**
     * Validation rules.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'lesson_id' => ['required', 'integer', 'exists:lessons,id'],
            'title' => ['required', 'string', 'max:255'],
            'pdf_url' => ['required', 'url', 'regex:/\.pdf(\?.*)?$/i'],
//            'pdf_file'  => ['required', 'file', 'mimetypes:application/pdf', 'max:10240'],

        ];
    }

    /**
     * Custom error messages.
     *
     * @return array<string, string>
     */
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
            'pdf_url.url' => 'The PDF URL must be a valid link.',
            'pdf_url.regex' => 'The file must have a .pdf extension.',
        ];
    }
}
