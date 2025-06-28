<?php

namespace App\Services;

use App\Http\Resources\CourseResource;
use App\Models\Course;

class RatingService
{
    public function addRatingCourse($courseId,$rating)
    {
        $user = auth()->user();
        $course = Course::find($courseId);

        if(!$course || $course->approval_status != 'approved') {
            return [
                'data' => null,
                'message' => 'course not found',
                'status' => 404
            ];
        }

        if ($user->ratingCourses()->where('course_id', $courseId)->exists()) {
            $user->ratingCourses()->updateExistingPivot($courseId, ['rating' => $rating]);
        } else {
            $user->ratingCourses()->attach($courseId, ['rating' => $rating]);
        }

        return [
            'data' => null,
            'message' => "Course was rated $rating stars successfully",
            'status' => 201
        ];
    }

    public function getCourseRating($courseId)
    {
        $student = auth()->user();
        $course = Course::find($courseId);
        if(!$course || $course->approval_status != 'approved') {
            return [
                'data' => null,
                'message' => 'course not found',
                'status' => 404
            ];
        }
        $rating = $student->ratings()->where('course_id', $courseId)->first();

        $studentRating = null;

        if($rating)
            $studentRating = $rating->rating;

        return [
            'data' =>new CourseResource($course,$studentRating),
            'message' => " successfully",
            'status' => 200
        ];
    }
}



