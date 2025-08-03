<?php

namespace App\Http\Requests\Quiz;

use App\Rules\OptionBelongsToQuestion;
use Illuminate\Foundation\Http\FormRequest;

class AnswerRequest extends FormRequest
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
        $rules = [
            'answers' => 'required|array|min:1',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.option_id' => ['required', 'exists:options,id'],
        ];


        foreach ($this->input('answers', []) as $index => $answer) {
            if (isset($answer['question_id'])) {
                $rules["answers.$index.option_id"][] = new OptionBelongsToQuestion($answer['question_id']);
            }
        }

        return $rules;

    }
}
