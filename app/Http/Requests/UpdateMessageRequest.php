<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\Message;

class UpdateMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $message = Message::query()->find($this->input('message_id'));

        if (!$message) {
            return false;
        }

        return $message->sender_id === Auth::id();
    }

    public function rules(): array
    {
        return [
            'message_id' => ['required', 'integer', Rule::exists('messages', 'id')],
            'content' => 'required|string|min:1',
        ];
    }
}
