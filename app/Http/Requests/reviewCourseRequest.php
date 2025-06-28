<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class reviewCourseRequest extends FormRequest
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
            'approval_status' => 'required|in:approved,rejected',
            'rejection_notes' => 'nullable|required_if:approval_status,rejected|string',
        ];
    }

    public function messages(): array
    {
        return [
            'approval_status' => 'The approval_status value must be "approved" or "rejected".',
        ];
    }
}
