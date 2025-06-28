<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetCoursesRequest extends FormRequest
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
            'teacher_id' => ['nullable', 'exists:users,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'order_by_rating' => ['nullable', Rule::in(['asc', 'desc'])],
            'order_by_price' => ['nullable', Rule::in(['asc', 'desc'])],
            'order_by_subscribers' => ['nullable', Rule::in(['asc', 'desc'])],
            'only_free' => ['nullable', 'boolean'],
            'only_completed' => ['nullable', 'boolean'],
            'approval_status' =>['nullable', Rule::in(['approved', 'pending', 'rejected'])],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.exists' => 'The selected category does not exist.',
            'teacher_id.exists' => 'The teacher does not exist.',
            'order_by_rating.in' => 'The rating order value must be "asc" or "desc".',
            'order_by_price.in' => 'The price order value must be "asc" or "desc".',
            'order_by_subscribers.in' => 'The subscribers order value must be "asc" or "desc".',
            'only_free.boolean' => 'The only_free field must be true or false.',
            'only_completed.boolean' => 'The only_completed field must be true or false.',
            'approval_status' => 'The approval status value must be "approved", "rejected" or "pending".',

        ];
    }

}
