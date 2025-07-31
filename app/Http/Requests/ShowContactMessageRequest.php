<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ShowContactMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        return $currentUser && $currentUser->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'message_id' => ['required', 'integer', 'exists:contact_us_messages,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'message_id.required' => 'The message ID is required.',
            'message_id.integer' => 'The message ID must be an integer.',
            'message_id.exists' => 'The specified message does not exist.',
        ];
    }
}
