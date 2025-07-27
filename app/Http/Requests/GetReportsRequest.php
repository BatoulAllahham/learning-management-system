<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class GetReportsRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        return $currentUser && $currentUser->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1',
        ];
    }
    public function messages(): array
    {
        return [
            'per_page.integer' => 'The reports per page must be an integer.',
            'per_page.min' => 'The reports per page must be at least :min.',
            'per_page.max' => 'The reports per page may not be greater than :max.',
            'page.integer' => 'The page number must be an integer.',
            'page.min' => 'The page number must be at least :min.',
        ];
    }
}
