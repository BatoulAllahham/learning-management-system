<?php

namespace App\Http\Resources;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CertificateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $course = Course::find($this->course_id)->first();

        return [
            'id' => $this->id,
            'course' => [
                'id' => $course->id,
                'title' => $course->title,
                'image_url' => $course->image_url,
            ],
            'certificate_url' => $this->certificate_url,
            'teacher_name' => $this->teacher_name,
        ];
    }
}
