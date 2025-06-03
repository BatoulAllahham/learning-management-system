<?php

namespace App\Http\Resources;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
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
            'teacher_name' => $this->teacher->username,
            'title' => $this->title,
            'count_lesson' => $this->count_lessons,
            'rating' => $this->rating,
            'price' => $this->is_free ? 'Free' : $this->price,
            'image_url' => $this->image_url,
            'tags' => $this->tags->pluck('tagName')->toArray()
        ];
    }
}
