<?php

namespace App\Http\Controllers;

use App\Http\Requests\Quiz\AnswerRequest;
use App\Responses\ApiResponse;
use App\Services\AnswerService;
use Throwable;

class AnswerController extends Controller
{
    use ApiResponse;
    private $answerService;

    public function __construct(AnswerService $answerService){
        $this->answerService = $answerService;
    }
    public function addAnswers(AnswerRequest $request)
    {
        $data =[];

        try {
            $data = $this->answerService->addAnswers($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }
}
