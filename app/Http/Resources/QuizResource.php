<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        foreach ($this->questions as $question) {
            $options = [];

            foreach ($question->options as $option) {
                $options[] = [
                    new OptionResource($option,$this->id),
                ];
            }

            $array[] = [
                'question_id' => $question->id,
                'question_text' => $question->question_text,
                'options' => $options,
            ];
        }


        return [
            'quiz_id' => $this->id,
            'questions' => $array,
            'is_solved' => $this->results()->where('user_id',auth()->user()->id)->first() ? true : false,
        ];
    }
}
