<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\Comment;
use App\Models\User;

class UpdateCommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Checks if the user is authenticated at all.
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
            'comment_id' => ['required', 'integer', 'exists:comments,id'],
            'content' => 'sometimes|required|string|min:1|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'comment_id.required' => 'The comment ID is required for the update.',
            'comment_id.integer' => 'The comment ID must be an integer.',
            'comment_id.exists' => 'The specified comment does not exist.',
            'content.required' => 'The comment content cannot be empty.',
            'content.string' => 'The comment content must be text.',
            'content.min' => 'The comment content must be at least :min characters long.',
            'content.max' => 'The comment content may not be longer than :max characters.',
        ];
    }
}
