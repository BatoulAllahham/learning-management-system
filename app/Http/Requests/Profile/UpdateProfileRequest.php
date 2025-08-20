<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check(); // Correct: Any authenticated user can update their own profile.
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'username' => 'nullable|string|regex:/^[\pL]{3,}\s+[\pL]{3,}$/u',
            'avatar_url'=> 'string|nullable|url' ,
            'birth_date'=>'date|nullable',
            'bio'=>'string|nullable'
        ];
    }

    public function messages() : array
    {
        return ([
            'username.regex' => 'The username must consist of exactly two words, and each word must be at least 3 letters long.',
            'avatar_url.string' =>' The avatar URL must be a string.',
            'avatar_url.url' =>' The avatar URL must be a valid link.',
            'birth_date.date'=>'The birth date must be a valid date format.',
            'bio.string'=>'The biography must be a text string.'
        ]);
    }
}
