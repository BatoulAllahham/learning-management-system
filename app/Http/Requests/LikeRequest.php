<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LikeRequest extends FormRequest
{
    /**
     * Define the mapping of simple type strings to their model class paths.
     *
     * @var array
     */
    protected array $typeMap = [
        'post'    => 'App\Models\Post',
        'lesson'  => 'App\Models\Lesson',
        'comment' => 'App\Models\Comment',
    ];

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $type = $this->input('likeable_type');

        if ($type && isset($this->typeMap[strtolower($type)])) {
            $this->merge([
                'likeable_type' => $this->typeMap[strtolower($type)],
            ]);
        }
    }


    public function authorize(): bool
    {
        return Auth::check();
    }


    public function rules(): array
    {
        return [
            'likeable_id'   => 'required|integer',
            'likeable_type' => 'required|string|in:' . implode(',', $this->typeMap),
        ];
    }

    public function messages(): array
    {
        return [
            'likeable_id.required'   => 'The resource ID is required.',
            'likeable_id.integer'    => 'The resource ID must be an integer.',
            'likeable_type.required' => 'The resource type is required.',
            'likeable_type.in'       => 'The resource type must be a post, lesson, or comment.',
        ];
    }
}
