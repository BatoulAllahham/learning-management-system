<?php

namespace App\Services;

use App\Http\Resources\CourseResource;
use App\Models\Course;

class FavoriteService
{
    public function manageFavorite($course_id)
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

        if($user->favoriteCourses()->where('course_id', $course_id)->exists()){
            $user->favoriteCourses()->detach($course);
            return [
                'data' => null,
                'message' => 'Course removed from favorite list',
                'status' => 200
            ];
        }

        $user->favoriteCourses()->syncWithoutDetaching($course);

        return [
            'data' => null,
            'message' => 'Course added to favorite list',
            'status' => 200
        ];

    }

    public function getFavoriteCourses()
    {
        $courses = auth()->user()->favoriteCourses()->latest()->get();

        if($courses->isEmpty()){
            return [
                'data' => null,
                'message' => 'You have not added any courses to your favorites yet',
                'status' => 200
            ];
        }

        return [
            'data' => CourseResource::collection($courses),
            'message' => 'get favorite courses list successfully',
            'status' => 200
        ];
    }
}
