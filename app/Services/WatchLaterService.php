<?php

namespace App\Services;

use App\Http\Resources\CourseResource;
use App\Models\Course;

class WatchLaterService
{
    public function manageWatchLater($course_id)
    {
        $user = auth()->user();
        $course = Course::find($course_id);
        if(!$course || $course->approval_status != 'approved')
        {
            return [
                'data' => null,
                'message' => 'Course not found',
                'status' => 404
            ];
        }

        if($user->watchLaterCourses()->where('course_id', $course_id)->exists()){
            $user->watchLaterCourses()->detach($course);
            return [
                'data' => null,
                'message' => 'Course removed from watch later list',
                'status' => 200
            ];
        }

        $user->watchLaterCourses()->syncWithoutDetaching($course);

        return [
            'data' => null,
            'message' => 'Course added to watch later list',
            'status' => 200
        ];

    }

    public function getWatchLaterCourses()
    {
        $courses = auth()->user()->watchLaterCourses()->latest()->get();

        if($courses->isEmpty()){
            return [
                'data' => null,
                'message' => 'You have not added any courses to your watch Later list yet',
                'status' => 200
            ];
        }

        return [
            'data' => CourseResource::collection($courses),
            'message' => 'get watch later courses list successfully',
            'status' => 200
        ];
    }
}
