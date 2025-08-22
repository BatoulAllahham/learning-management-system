<?php

namespace App\Services;

use App\Http\Resources\ResultResource;
use App\Models\Certificate;
use App\Models\Question;
use App\Models\Result;
use Illuminate\Support\Facades\DB;

class AnswerService
{
    public function addAnswers($request)
    {
       // DB::beginTransaction();

        $q = Question::find($request->answers[0]["question_id"]);

        $quiz = $q->quiz;

        if($quiz->results()->where('user_id',auth()->user()->id)->first()){
            return [
                'data' => null,
                'message' => 'The questions for this quiz have been answered before.',
                'status' => 400
            ];
        }

        $viewService = app(\App\Services\ViewService::class);

        if(!$viewService->lessonIsCompleted($quiz->course_id)){
            return [
                'data' => null,
                'message' => 'Lessons is not completed ,please complete it first',
                'status' => 403
            ];
        }

        $certificateService = app(\App\Services\CertificateService::class);

        $certificate_url = $certificateService->generateCertificate($request,$quiz->course_id);

        foreach ($request->answers as $answer) {
            if(!auth()->user()->answers()->where('question_id', $answer['question_id'])->exists()){
                auth()->user()->answers()->create($answer);
            }

        }


        $correct_answers =0;
        $wrong_answers = 0;
        foreach ($quiz->questions as $question) {
            $answer = $question->answers()->where('user_id',auth()->user()->id)->first();

            if($answer){
                if($answer->option->is_correct) $correct_answers ++;
                else $wrong_answers ++;
            }

        }

        $result = Result::create([
            'user_id' => auth()->user()->id,
            'quiz_id' => $quiz->id,
            'total_questions' => $quiz->questions->count(),
            'correct_answers' => $correct_answers,
            'wrong_answers' => $wrong_answers,
        ]);

        auth()->user()->completedCourses()->attach($quiz->course_id, [
            'degree' =>  (int) ($result->correct_answers * 100 / $result->total_questions),
        ]);



//        if(!$certificate_url){
//            DB::rollBack();
//            return [
//                'data' => null,
//                'message ' => 'something went wrong please try again ',
//                'status' => 500
//            ];
//        }


        Certificate::create([
            'user_id' => auth()->user()->id,
            'course_id' => $quiz->course_id,
            'certificate_url' => $certificate_url,
            'teacher_name' => $quiz->course->teacher->username,
        ]);



        return [
            'data' => new ResultResource($result),
            'message' => "Answer added successfully",
            'status' => 201
        ];

    }
}
