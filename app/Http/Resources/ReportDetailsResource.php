<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'content' => $this->content,
            'created_at' => $this->created_at ? $this->created_at->toDateTimeString() : null,
            'reporter_username' => $this->whenLoaded('user', fn () => $this->user->username),
            'lesson_id' => $this->whenLoaded('lesson', fn () => $this->lesson->id),
            'lesson_title' => $this->whenLoaded('lesson', fn () => $this->lesson->title),
            'course_id' => $this->whenLoaded('lesson', fn () => $this->lesson->course_id),
        ];
    }
}
