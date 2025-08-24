<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MessageRequest extends FormRequest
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
            'receiver_id' => ['required','integer', Rule::exists('users','id')],
            'content'=>'required|string'
        ];
    }


    public function messages()
    {
        return [
            'receiver_id.required' => 'A recipient is required.',
            'receiver_id.integer' => 'The recipient ID must be an integer.',
            'receiver_id.exists' => 'The selected recipient does not exist.',
            'content.required' => 'The message content cannot be empty.',
            'content.string' => 'The message content must be text.',
            'content.max' => 'The message content may not be greater than :max characters.',
        ];
    }
}
