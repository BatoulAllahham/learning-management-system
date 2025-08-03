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

        $viewService = app(\App\Services\ViewService::class);

        if($request->is('api/completedCourses')){
            return [
                'id' => $this->id,
                'title' => $this->title,
                'teacher' => [
                    'id' => $this->teacher->id,
                    'teacher_name' => $this->teacher->username,
                ],
                'degree' =>  auth()->user()->completedCourses()->where('course_id',$this->id)->pluck('degree')->first(),
                'image_url' => $this->image_url,
            ];
        }

        if($request->is('api/courses/ongoing')){
            return [
                'id' => $this->id,
                'title' => $this->title,
                'teacher' => [
                    'id' => $this->teacher->id,
                    'teacher_name' => $this->teacher->username,
                ],
                'percentCompletedLessons' => $viewService->completeLessonCount($this->id)['percentCompletedLessons'],
                'image_url' => $this->image_url
            ];
        }



        if($request->is('api/course/rating/*')){
            return [
                'id' => $this->id,
                'title' => $this->title,
                'rating' =>  round($this->ratings()->avg('rating'), 2),
                'ratings_count' => $this->ratings->count(),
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
            'ratings_count' => $this->ratings->count(),
            'price' => $this->is_free ? 'Free' : $this->price,
            'is_completed' => $this->is_completed,
            'student_completed_count' => $this->completedStudents->count(),
            'approval_status' => $this->approval_status,
            'image_url' => $this->image_url,
            'subscribers_count' => $this->subscriptions->count(),
            'created_at' => $this->created_at->format('d M Y, H:i'),

        ];
    }
}
