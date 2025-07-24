<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BlockUserRequest extends FormRequest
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
            'blocked_user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id'),
                function ($attribute, $value, $fail) {
                    if ((int)$value === $this->user()->id)
                        $fail('You cannot block yourself');
                }
            ]
        ];
    }

    public function messages()
    {
        return
            [
                'blocked_user_id.required' => 'The ID of the user to block is required.',
                'blocked_user_id.integer' => 'The user ID to block must be an integer.',
                'blocked_user_id.exists' => 'The user you are trying to block does not exist.',
            ];
    }


}
