<?php

namespace App\Http\Controllers;

use App\Http\Requests\Quiz\QuizRequest;
use App\Responses\ApiResponse;
use App\Services\QuizService;
use Throwable;

class QuizController extends Controller
{
    use ApiResponse;
    private $quizService;

    public function __construct(QuizService $quizService){
        $this->quizService = $quizService;
    }
    public function quiz($quizId)
    {
        $data =[];

        try {
            $data = $this->quizService->quiz($quizId);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function createQuiz(QuizRequest $request)
    {
        $data =[];

        try {
            $data = $this->quizService->createQuiz($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }
}
