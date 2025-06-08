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

    private $studentRating;

    public function __construct($resource, $studentRating = null)
    {
        parent::__construct($resource);
        $this->studentRating = $studentRating;
    }
    public function toArray(Request $request): array
    {

        $totalSeconds = $this->lessons->sum('video_duration');

        $subscribers_count = $this->students->count();


        if($request->is('api/courses/ongoing')){
            return [
                'id' => $this->id,
                'teacher' => [
                    'id' => $this->teacher->id,
                    'teacher_name' => $this->teacher->username,
                ],
                'percentage_complete' => 0,
            ];
        }

        if(
            $request->is('api/course/details/*') ||
            $request->is('api/course/create') ||
            $request->is('api/course/update/*')
        ){
            return [
                'id' => $this->id,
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
                'image_url' => $this->image_url,
                'description' => $this->description,
                'requirements_to_start' => $this->requirements_to_start,
                'tags' => $this->tags->pluck('tagName')->toArray()
            ];
        }

        if($request->is('api/course/rating/*')){
            return [
                'id' => $this->id,
                'title' => $this->title,
                'rating' =>  round($this->ratings()->avg('rating'), 2),
                'myRating' => $this->studentRating,
                'image_url' => $this->image_url,
            ];
        }

        return [
            'id' => $this->id,
            'teacher' => [
                'id' => $this->teacher->id,
                'teacher_name' => $this->teacher->username,
            ],
            'title' => $this->title,
            'lessons_count' => $this->lessons->count(),
            'course_duration' => gmdate('H:i:s', $totalSeconds),
            'rating' =>  round($this->ratings()->avg('rating'), 2),
            'price' => $this->is_free ? 'Free' : $this->price,
            'status' => $this->status,
            'image_url' => $this->image_url,
            'subscribers_count' => $this->subscriptions->count(),
        ];
    }
}
