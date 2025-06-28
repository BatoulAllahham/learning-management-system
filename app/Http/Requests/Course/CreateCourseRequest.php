<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class CreateCourseRequest extends FormRequest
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
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string',
            'requirements_to_start' => 'required|string',
            'description' => 'required|string',
            'price' => 'nullable|numeric|min:0',
            'image_url' => 'required|url',
            'tags' => 'sometimes|array',
            'tags.*' => 'string',

            'lessons' => 'required|array',
            'lessons.*.title' => 'required|string',
            'lessons.*.description' => 'required|string',
            'lessons.*.image_url' => 'required|url',
            'lessons.*.video_url' => 'required|url',
            'lessons.*.video_duration' => 'required|integer',
            'lessons.*.is_free' => 'required|boolean',
        ];
    }
}
