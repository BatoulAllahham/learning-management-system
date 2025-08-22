<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Lesson;

class ViewService
{
    public function viewLesson($lessonId)
    {
        $user = auth()->user();
        $lesson = Lesson::find($lessonId);

        if(!$lesson)
        {
            return [
                'data' => null,
                'message' => 'Lesson not found',
                'status' => 404
            ];
        }

        if(!$lesson->is_free && !auth()->user()->subscriptions()->where('course_id', $lesson->course->id)->exists()){
            return [
                'data' => 'null',
                'message' => 'This lesson is not free. Please subscribe to the course to access it.',
                'status' => 403
            ];
        }

        if($user->viewLesson()->where('lesson_id', $lessonId)->exists()){
            return [
                'data' => null,
                'message' => 'Lesson has been viewed already.',
                'status' => 409
            ];
        }

        $user->viewLesson()->syncWithoutDetaching($lesson);

        return [
            'data' => null,
            'message' => 'Lesson has been viewed successfully.',
            'status' => 200
        ];

    }


    public function lessonIsCompleted($courseId)
    {
        $course  = Course::find($courseId);

        foreach ($course->lessons as $lesson) {
            if(!auth()->user()->viewLesson()->where('lesson_id',$lesson->id)->exists()){
                return false;
            }
        }
        return true;
    }

    public function completeLessonCount($courseId)
    {
        $course  = Course::find($courseId);
        $completeLessons = 0;
        foreach ($course->lessons as $lesson) {
            if(auth()->user()->viewLesson()->where('lesson_id',$lesson->id)->exists()){
                $completeLessons ++;
            }
        }
        $percent = $completeLessons * 100 / $course->lessons->count();
        $percentCompletedLessons = 0;

      //  if($course->is_completed){
            if($course->quiz()->exists()){
                $quiz = $course->quiz()->first();
                if($quiz->results()->where('user_id',auth()->user()->id)->first()){
                    $percentCompletedLessons = $percent;
                }else $percentCompletedLessons = $percent - 1;
            }else $percentCompletedLessons = $percent - 1;
       // }else $percentCompletedLessons = $percent - 1;

        return [
            'completeLessons' => $completeLessons,
            'incompleteLessons' => $course->lessons->count() - $completeLessons,
            'percentCompletedLessons' => $percentCompletedLessons < 0 ? 0 : $percentCompletedLessons,
        ];
    }
}
