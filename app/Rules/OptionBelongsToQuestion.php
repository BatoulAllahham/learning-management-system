<?php

namespace App\Rules;

use App\Models\Option;
use Closure;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Contracts\Validation\ValidationRule;

class OptionBelongsToQuestion implements Rule
{
    protected $questionId;

    public function __construct($questionId)
    {
        $this->questionId = $questionId;
    }

    public function passes($attribute, $value)
    {

        return Option::where('id', $value)
            ->where('question_id', $this->questionId)
            ->exists();
    }

    public function message()
    {
        return 'The selected option does not belong to the specified question.';
    }
}
