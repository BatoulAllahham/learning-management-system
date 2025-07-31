<?php

namespace App\Http\Requests;

use App\Enums\media_types;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        return $currentUser && $currentUser->role === 'teacher' ;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $mediaTypes = implode(',', array_column(media_types::cases(), 'value'));
        return [
            'post_id' => 'required|integer|exists:posts,id',
            'title'=>'sometimes|string|max:255',
            'content'=>'sometimes|string|required_without:media_url',
            'media_url' => 'sometimes|nullable|string|url|max:2048',
            'media_types' => 'sometimes|required_with:media_url|string|in:' . $mediaTypes,
        ];
    }
}
