<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class GetReportDetailsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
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
            'report_id'=>['required','integer','exists:reports,id']
        ];
    }
    public function messages(): array
    {
        return [
            'report_id.required' => 'The report ID is required.',
            'report_id.integer' => 'The report ID must be an integer.',
            'report_id.exists' => 'The specified report does not exist.',
        ];
    }
}
