<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCommentRequest extends FormRequest
{
    /**
     * Map short type names to their fully-qualified model class names.
     */
    protected array $typeMap = [
        'post'   => 'App\Models\Post',
        'lesson' => 'App\Models\Lesson',
    ];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Prepare data before validation.
     */
    protected function prepareForValidation(): void
    {
        $type = $this->input('commentable_type');

        if ($type && isset($this->typeMap[strtolower($type)])) {
            $this->merge([
                'commentable_type' => $this->typeMap[strtolower($type)],
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'commentable_id'   => 'required|integer',
            'commentable_type' => 'required|string|in:' . implode(',', $this->typeMap),
            'content'          => 'required|string|min:1|max:1000',
            'comment_parent_id' => [
                'nullable',
                'integer',
                'exists:comments,id'
            ]
        ];
    }
}
