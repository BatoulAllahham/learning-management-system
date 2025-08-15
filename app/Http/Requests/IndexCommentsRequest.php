<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexCommentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Map short type names to their fully-qualified model class names.
     */
    protected array $typeMap = [
        'post'   => 'App\Models\Post',
        'lesson' => 'App\Models\Lesson',
    ];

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

    public function rules(): array
    {
        return [
            'commentable_id'   => 'required|integer',
            'commentable_type' => 'required|string|in:' . implode(',', $this->typeMap),
            'per_page'         => 'nullable|integer|min:1|max:100',
            'page'             => 'nullable|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'commentable_id.required'   => 'The ID of the post or lesson is required.',
            'commentable_id.integer'    => 'The resource ID must be an integer.',
            'commentable_type.required' => 'The resource type (post or lesson) is required.',
            'commentable_type.in'       => 'The resource type must be either post or lesson.',
        ];
    }

    /**
     * After validation hooks (Laravel 10+ style)
     */
    public function after(): array
    {
        return [
            function ($validator) {
                $commentable = $this->getCommentableModel();

                if (!$commentable) {
                    $validator->errors()->add(
                        'commentable_id',
                        'The specified resource does not exist.'
                    );
                }
            }
        ];
    }

    /**
     * Helper to retrieve the commentable model instance.
     */
    protected function getCommentableModel()
    {
        $type = $this->input('commentable_type');
        $id   = $this->input('commentable_id');

        if ($type && $id && class_exists($type)) {
            return $type::find($id);
        }

        return null;
    }
}
