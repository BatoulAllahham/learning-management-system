<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonPdfResource extends JsonResource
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
            'lesson_id' => $this->lesson_id,
            'pdf_pages' => $this->when(isset($this->pdf_pages), $this->pdf_pages),
            'title' => $this->title,
            'pdf_url' => $this->pdf_url,
            'image_pdf_url' => $this->image_pdf_url,
            'created_at' => $this->created_at ? $this->created_at->toDateTimeString() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toDateTimeString() : null,
            'lesson_title' => $this->whenLoaded('lesson', function() {
                return $this->lesson->title;
            }),
        ];
    }
}
