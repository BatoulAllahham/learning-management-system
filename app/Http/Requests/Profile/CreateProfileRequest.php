<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class CreateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'avatar_url' => 'nullable|string|url|max:2048',
            'birth_date' => 'nullable|date',
            'bio' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [

            'avatar_url.max' => 'The avatar URL is too long. Please provide a shorter link.',
            'birth_date.date' => 'The birth date must be a valid date format.',

            // Bio
            'bio.string' => 'The biography must be text.',
            'bio.max' => 'The biography may not be longer than 1000 characters.',
        ];
    }


}
