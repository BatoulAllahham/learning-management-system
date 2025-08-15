<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DeleteCommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Only authenticated users can attempt to delete a comment.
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
            'comment_id' => ['required', 'integer',Rule::exists('comments', 'id'),],
        ];
    }

    public function messages(): array
    {
        return [
            'comment_id.required' => 'The comment ID is required for the delete operation.',
            'comment_id.integer' => 'The comment ID must be an integer.',
            'comment_id.exists' => 'The specified comment does not exist.',
        ];
    }
}
