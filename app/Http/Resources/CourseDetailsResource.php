<?php

namespace App\Http\Resources;

use App\Models\Rating;
use Carbon\Carbon;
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
                'ratings_count' => $this->ratings->count(),
                'price' => $this->is_free ? 'Free' : $this->price,
                'is_completed' => $this->is_completed,
                'approval_status' => $this->approval_status,
                'rejection_notes' =>$this->rejection_notes,
                'image_url' => $this->image_url,
                'description' => $this->description,
                'requirements_to_start' => $this->requirements_to_start,
                'tags' => $this->tags->pluck('tagName')->toArray(),
                'created_at' => $this->created_at->format('d M Y, H:i'),
                'deleted_at' => Carbon::parse($this->deleted_at)
            ];
        }

        $myEarnings = auth()->user()->role == 'admin'? $this->subscriptions->sum('platform_earning') :
            $this->subscriptions->sum('teacher_earning') ;
        if(auth()->user()->role != 'student'){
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
                'ratings_count' => $this->ratings->count(),
                'price' => $this->is_free ? 'Free' : $this->price,
                'is_completed' => $this->is_completed,
                'student_completed_count' => $this->completedStudents->count(),
                'approval_status' => $this->approval_status,
                'image_url' => $this->image_url,
                'description' => $this->description,
                'requirements_to_start' => $this->requirements_to_start,
                'is_subscribed' => auth()->user()->subscribedCourses()->where('course_id',$this->id)->exists(),
                'is_favorite' => auth()->user()->favoriteCourses()->where('course_id',$this->id)->exists(),
                'is_add_to_watch_later' => auth()->user()->watchLaterCourses()->where('course_id',$this->id)->exists(),
                'tags' => $this->tags->pluck('tagName')->toArray(),
                'my_earnings' => $myEarnings,
                'quiz' => $this->quiz ? [
                    'id' => $this->quiz->id,
                    'is_solved' => $this->quiz->results()->where('user_id',auth()->user()->id)->first() ? true : false,
                ] : null ,
                'created_at' => $this->created_at->format('d M Y, H:i'),
                'deleted_at' => Carbon::parse($this->deleted_at),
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
            'ratings_count' => $this->ratings->count(),
            'price' => $this->is_free ? 'Free' : $this->price,
            'is_completed' => $this->is_completed,
            'student_completed_count' => $this->completedStudents->count(),
            'approval_status' => $this->approval_status,
            'image_url' => $this->image_url,
            'description' => $this->description,
            'requirements_to_start' => $this->requirements_to_start,
            'is_subscribed' => auth()->user()->subscribedCourses()->where('course_id',$this->id)->exists(),
            'is_favorite' => auth()->user()->favoriteCourses()->where('course_id',$this->id)->exists(),
            'is_add_to_watch_later' => auth()->user()->watchLaterCourses()->where('course_id',$this->id)->exists(),
            'tags' => $this->tags->pluck('tagName')->toArray(),
            'quiz' => $this->quiz ? [
                'id' => $this->quiz->id,
                'is_solved' => $this->quiz->results()->where('user_id',auth()->user()->id)->first() ? true : false,
            ] : null ,
            'created_at' => $this->created_at->format('d M Y, H:i'),
            'deleted_at' => Carbon::parse($this->deleted_at),
            'my_rating' => Rating::where('student_id', auth()->id())->where('course_id', $this->id)->first()->rating ?? 'add rating',
        ];
    }
}
