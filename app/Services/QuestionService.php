<?php

namespace App\Services;

use App\Http\Resources\OptionResource;
use App\Http\Resources\QuestionResource;
use App\Http\Resources\QuizResource;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;

class QuestionService
{
    public function addQuestion($request)
    {
        $quiz = Quiz::find($request->quiz_id);

        $teacher = auth()->user();

        if ($quiz->course->teacher_id !== $teacher->id) {
            return [
                'data' => null,
                'message' => 'You are not authorized to create lessons for this course.',
                'status' => 403
            ];
        }

        if(!$quiz){
            return [
                'data' => null,
                'message' => 'Quiz not found',
                'status' => 404
            ];
        }

        $question = $quiz->questions()->create([
            'question_text' => $request->question_text,
        ]);

        foreach ($request->options as $op){
            $option = $question->options()->create([
                'option_text'=> $op['option_text'],
                'is_correct' => $op['is_correct']
            ]);
        }

        return [
            'data' => new QuestionResource($question),
            'message' => 'Question added successfully',
            'status' => 201
        ];

    }


    public function updateQuestion($request, $questionId)
    {
        $question = Question::find($questionId);

        $teacher = auth()->user();

        if ($question->quiz->course->teacher_id !== $teacher->id) {
            return [
                'data' => null,
                'message' => 'You are not authorized to create lessons for this course.',
                'status' => 403
            ];
        }

        if(!$question){
            return [
                'data' => null,
                'message' => '$question not found',
                'status' => 404
            ];
        }

        if($request->options){
            foreach ($request->options as $option){
                if(!$question->options()->where('id',$option['id'])->first()){
                    return [
                      'data' => null,
                      'message' => 'Option not found',
                      'status' => 404
                    ];
                }
            }
        }

        $question->update([
            'question_text' => $request->question_text ?? $question->question_text,
        ]);

        if($request->options){
            foreach ($request->options as $option){
                $this->updateOption($option,$option['id']);
            }
        }

        return [
            'data' => new QuizResource($question->quiz),
            'message' => 'Question updated successfully',
            'status' => 200
        ];
    }

    public function updateOption($request, $optionId)
    {
        $option = Option::find($optionId);

        $teacher = auth()->user();

        if ($option->question->quiz->course->teacher_id !== $teacher->id) {
            return [
                'data' => null,
                'message' => 'You are not authorized to create lessons for this course.',
                'status' => 403
            ];
        }

        if(!$option){
            return [
                'data' => null,
                'message' => '$option not found',
                'status' => 404
            ];
        }

        $option->update([
            'option_text' => $request['option_text'] ?? $option->option_text,
            'is_correct' => $request['is_correct'] ?? $option->is_correct,
        ]);

        $question = $option->question;


        return [
            'data' => new QuizResource($option->question->quiz),
            'message' => 'Question updated successfully',
            'status' => 200
        ];
    }

    public function deleteQuestion($questionId)
    {
        $question = Question::find($questionId);

        $teacher = auth()->user();

        if ($question->quiz->course->teacher_id !== $teacher->id) {
            return [
                'data' => null,
                'message' => 'You are not authorized to create lessons for this course.',
                'status' => 403
            ];
        }

        if(!$question){
            return [
                'data' => null,
                'message' => 'question not found',
                'status' => 404
            ];
        }

        $quiz = $question->quiz;

        $question->delete();

        return [
            'data' => new QuizResource($quiz),
            'message' => 'question deleted successfully',
            'status' => 200
        ];
    }
}
