<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\Conversation;
use App\Models\User;

class DeleteConversationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Only the user who is a part of the conversation can delete it.
     */
    public function authorize(): bool
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        $conversationId = $this->input('conversation_id');
        if (!$currentUser || !$conversationId) {
            return false;
        }
        $conversation = Conversation::query()->find($conversationId);
        return $conversation && ($conversation->sender_id === $currentUser->id || $conversation->receiver_id === $currentUser->id);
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
