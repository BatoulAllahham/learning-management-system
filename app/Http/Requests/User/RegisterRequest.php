<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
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
            'username' => 'required|string|regex:/^[\pL]{3,}\s+[\pL]{3,}$/u',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'fcm_token' => 'required|string'
        ];
    }

    public function messages()
    {
        return [
            'username.regex' => 'The username must consist of exactly two words, and each word must be at least 3 letters long.',
        ];
    }



}
