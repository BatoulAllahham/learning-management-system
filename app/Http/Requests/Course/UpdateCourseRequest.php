<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'sometimes|string',
            'category_id' => 'sometimes|exists:categories,id',
            'requirements_to_start' => 'sometimes|string',
            'description' => 'sometimes|string',
            'price' => 'nullable|numeric|min:0',
            'status' => 'sometimes|in:completed,incompleted',
            'image_url' => 'sometimes|image',
            'tags' => 'sometimes|array',
            'tags.*' => 'string',
        ];
    }
}
