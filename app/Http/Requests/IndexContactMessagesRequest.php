<?php

namespace App\Http\Requests;

use App\Enums\MessageStatus;
use App\Enums\MessageType;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class IndexContactMessagesRequest extends FormRequest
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
        $messageTypes = implode(',', array_column(MessageType::cases(), 'value'));
        $messageStatuses = implode(',', array_column(MessageStatus::cases(), 'value'));

        return [
            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1',
            'status' => 'nullable|string|in:' . $messageStatuses, // Filter by message status
            'message_type' => 'nullable|string|in:' . $messageTypes, // Filter by message type
            'user_id' => 'nullable|integer|exists:users,id', // Filter by sender (if needed)
        ];
    }
    public function messages(): array
    {
        return [
            'per_page.integer' => 'Messages per page must be an integer.',
            'per_page.min' => 'Messages per page must be at least :min.',
            'per_page.max' => 'Messages per page may not be greater than :max.',
            'page.integer' => 'The page number must be an integer.',
            'page.min' => 'The page number must be at least :min.',
            'status.in' => 'Invalid message status. Must be read or unread.',
            'message_type.in' => 'Invalid message type. Must be suggestion, complaint, or question.',
            'user_id.exists' => 'The specified user does not exist.',
        ];
    }
}
