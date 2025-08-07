<?php

namespace App\Http\Controllers;

use App\Http\Requests\Quiz\QuestionRequest;
use App\Http\Requests\Quiz\UpdateQuestionRequest;
use App\Responses\ApiResponse;
use App\Services\QuestionService;
use Throwable;

class QuestionController extends Controller
{
    use ApiResponse;
    private $questionService;

    public function __construct(QuestionService $questionService){
        $this->questionService = $questionService;
    }


    public function addQuestion(QuestionRequest $request)
    {
        $data =[];

        try {
            $data = $this->questionService->addQuestion($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function updateQuestion(UpdateQuestionRequest $request,$questionId)
    {
        $data =[];

       // try {
            $data = $this->questionService->updateQuestion($request,$questionId);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
//        }catch (Throwable $throwable){
//            return $this->apiResponse(null,$throwable->getMessage(),500);
//        }
    }

    public function updateOption(UpdateQuestionRequest $request,$optionId)
    {
        $data =[];

        try {
            $data = $this->questionService->updateOption($request,$optionId);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }


    public function deleteQuestion(UpdateQuestionRequest $request,$questionId)
    {
        $data =[];

        try {
            $data = $this->questionService->deleteQuestion($questionId);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

}
