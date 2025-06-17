<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\media_types;


class CreatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {

        return $this->user()->role === 'teacher';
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
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'media_url'=>'nullable|string|max:2048',
            'media_types'=>'required_with:media_url|string|in:'.$mediaTypes,
        ];
    }
}
