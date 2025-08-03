<?php

namespace App\Http\Resources;

use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResultResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $quiz = Quiz::find($this->quiz_id)->first();

        return [
            'total_questions' => $this->total_questions,
            'correct_answers' => $this->correct_answers,
            'wrong_answers' => $this->wrong_answers,
            'skipped_questions' => $quiz->questions->count()-($this->correct_answers + $this->wrong_answers),
            'degree' =>  (int) ($this->correct_answers * 100 / $this->total_questions),
        ];
    }
}
