<?php

namespace App\Services;

use App\Http\Resources\QuizResource;
use App\Models\Course;
use App\Models\Quiz;

class QuizService
{
    public function quiz($quizId)
    {
        $quiz = Quiz::with('questions.options')->find($quizId);

        if(!$quiz){
            return [
                'data' => null,
                'message' => 'Quiz not found',
                'status' => 404
            ];
        }

        $viewService = app(\App\Services\ViewService::class);

        if(auth()->user()->role == 'student' && !$viewService->lessonIsCompleted($quiz->course_id)){
            return [
                'data' => null,
                'message' => 'Lessons is not completed ,please complete it first',
                'status' => 403
            ];
        }

        return [
            'data' => new QuizResource($quiz),
            'message' => 'Get Quiz successfully',
            'status' => 200
        ];
    }


    public function createQuiz($request)
    {

        $course = Course::find($request->course_id);
        $teacher = auth()->user();

        if ($course->teacher_id !== $teacher->id) {
            return [
                'data' => null,
                'message' => 'You are not authorized to create lessons for this course.',
                'status' => 403
            ];
        }


        if($course->quiz()->where('course_id', $request->course_id)->first()){
            return [
                'data' => null,
                'message' => 'quiz already exist',
                'status' => 409
            ];
        }


        $quiz = Quiz::create(['course_id' => $request->course_id]);

        foreach ($request->questions as $q){
            $question = $quiz->questions()->create([
                'question_text' => $q['question_text']
            ]);
            foreach ($q['options'] as $op){
                $option = $question->options()->create([
                    'option_text'=> $op['option_text'],
                    'is_correct' => $op['is_correct']
                ]);
            }
        }

        $course->is_completed = true;
        $course->save();


        return [
            'data' => new QuizResource($quiz),
            'message' => ' Quiz created successfully',
            'status' => 201
        ];
    }

}
