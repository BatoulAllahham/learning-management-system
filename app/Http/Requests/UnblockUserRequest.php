<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UnblockUserRequest extends FormRequest
{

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
            'unblocked_user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id'),
                function ($attribute, $value, $fail) {
                    if ((int)$value === $this->user()->id) {
                        $fail('You cannot unblock yourself.');
                    }
                },
            ],
        ];
    }

    /**
     * Get custom messages for validation errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'unblocked_user_id.required' => 'The ID of the user to unblock is required.',
            'unblocked_user_id.integer' => 'The user ID to unblock must be an integer.',
            'unblocked_user_id.exists' => 'The user you are trying to unblock does not exist.',
        ];
    }
}
