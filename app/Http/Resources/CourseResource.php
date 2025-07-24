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


        if($request->is('api/courses/ongoing')){
            return [
                'id' => $this->id,
                'title' => $this->title,
                'teacher' => [
                    'id' => $this->teacher->id,
                    'teacher_name' => $this->teacher->username,
                ],
                'percentage_complete' => 0,
                'image_url' => $this->image_url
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

         if($request->is('api/course/title/search')){
             return [
                 'title' => $this->title,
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
            'rating' =>  round($this->ratings()->avg('rating'), 2),
            'price' => $this->is_free ? 'Free' : $this->price,
            'status' => $this->status,
            'approval_status' => $this->approval_status,
            'image_url' => $this->image_url,
            'subscribers_count' => $this->subscriptions->count(),
        ];
    }
}
