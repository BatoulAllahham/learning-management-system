<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuestionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        foreach ($this->options as $option) {
            $options[] = [
                new OptionResource($option,$this->id),
            ];
        }
        return [
            'id' => $this->id,
            'question_text' => $this->question_text,
            'options' => $options,
        ];
    }
}
