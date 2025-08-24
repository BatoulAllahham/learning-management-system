<?php

namespace App\Http\Requests;

use App\Models\Conversation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetChatByIdRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $conversationId = $this->input('conversation_id');
        $userId = $this->user()->id;
        $conversation = Conversation::query()->find($conversationId);
        if (!$conversation) {
            return false;
        }
        return $conversation->sender_id === $userId || $conversation->receiver_id === $userId;

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'conversation_id' => ['required', 'integer', Rule::exists('conversations', 'id')],

        ];
    }
}
