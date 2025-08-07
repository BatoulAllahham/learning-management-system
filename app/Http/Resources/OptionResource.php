<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OptionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    private $quiz_id;

    public function __construct($resource, $quiz_id = null)
    {
        parent::__construct($resource);
        $this->quiz_id = $quiz_id;
    }
    public function toArray(Request $request): array
    {

        if(auth()->user()->role != 'student') {
            return [
                'id' => $this->id,
                'option_text' => $this->option_text,
                'is_correct' => $this->is_correct,
                'color' => $this->is_correct ? "green" : "white",
            ];
        }

        if($this->quiz_id && auth()->user()->results()->where('quiz_id', $this->quiz_id)->first()){
            if($this->is_correct){
                return [
                    'id' => $this->id,
                    'option_text' => $this->option_text,
                    'color' => $this->answers()->where('user_id', auth()->user()->id)->first() ? "green" : "blue"
                ];
            }

            return [
                'id' => $this->id,
                'option_text' => $this->option_text,
                'color' => $this->answers()->where('user_id', auth()->user()->id)->first() ? "red" : "white"
            ];
        }

        return [
            'id' => $this->id,
            'option_text' => $this->option_text,
            'color' => 'white'
        ];
    }
}
