<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class FollowUserRequest extends FormRequest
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
            'followed_user_id'=>[
                'required',
                'integer',
                Rule::exists('users', 'id'),
                function ($attribute, $value, $fail) {
                    if ((int)$value === $this->user()->id)
                        $fail('You cannot follow yourself');
                }
            ]
        ];
    }

    public function messages()
    {
        return
            [
                'followed_user_id.required' => 'The ID of the user to follow is required.',
                'followed_user_id.integer' => 'The user ID to follow must be an integer.',
                'followed_user_id.exists' => 'The user you are trying to follow does not exist.',
            ];
    }
}
