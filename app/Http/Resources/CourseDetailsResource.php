<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $totalSeconds = $this->lessons->sum('video_duration');

        if ($request->is('api/course/review/*') || $this->approval_status != 'approved') {
            return [
                'id' => $this->id,
                'category' =>[
                    'id' =>$this->category->id,
                    'name'=> $this->category->name
                ],
                'teacher' => [
                    'id' => $this->teacher->id,
                    'teacher_name' => $this->teacher->username,
                ],
                'title' => $this->title,
                'lessons_count' => $this->lessons->count(),
                'course_duration' => gmdate('H:i:s', $totalSeconds),
                'subscribers_count' => $this->subscriptions->count(),
                'rating' => round($this->ratings()->avg('rating'), 2),
                'price' => $this->is_free ? 'Free' : $this->price,
                'status' => $this->status,
                'approval_status' => $this->approval_status,
                'rejection_notes' =>$this->rejection_notes,
                'image_url' => $this->image_url,
                'description' => $this->description,
                'requirements_to_start' => $this->requirements_to_start,
                'tags' => $this->tags->pluck('tagName')->toArray()
            ];
        }

        return [
            'id' => $this->id,
            'category' =>[
                'id' =>$this->category->id,
                'name'=> $this->category->name
            ],
            'teacher' => [
                'id' => $this->teacher->id,
                'teacher_name' => $this->teacher->username,
            ],
            'title' => $this->title,
            'lessons_count' => $this->lessons->count(),
            'course_duration' => gmdate('H:i:s', $totalSeconds),
            'subscribers_count' => $this->subscriptions->count(),
            'rating' => round($this->ratings()->avg('rating'), 2),
            'price' => $this->is_free ? 'Free' : $this->price,
            'status' => $this->status,
            'approval_status' => $this->approval_status,
            'image_url' => $this->image_url,
            'description' => $this->description,
            'requirements_to_start' => $this->requirements_to_start,
            'is_subscribed' => auth()->user()->subscribedCourses()->where('course_id',$this->id)->exists(),
            'tags' => $this->tags->pluck('tagName')->toArray()
        ];
    }
}
