<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ContactingMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $currentUser = Auth::user();
        if(!$currentUser)
            return false;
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
            'message_type' => 'required|string|in:suggestion,complaint,question',
            'content' => 'required|string|min:10|max:2000',
        ];
    }
    public function messages(): array
    {
        return [
            'message_type.required' => 'The message type is required.',
            'message_type.string' => 'The message type must be a string.',
            'message_type.in' => 'The message type must be one of: suggestion, complaint, or question.',
            'content.required' => 'The message content cannot be empty.',
            'content.string' => 'The message content must be text.',
            'content.min' => 'The message content must be at least :min characters long.',
            'content.max' => 'The message content may not be longer than :max characters.',
        ];
    }
}
