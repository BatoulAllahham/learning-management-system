<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Responses\ApiResponse;
use App\Services\ViewService;
use Illuminate\Http\Request;
use Throwable;

class ViewController extends Controller
{
    use ApiResponse;
    private $viewService;

    public function __construct(ViewService $viewService){
        $this->viewService = $viewService;
    }
    public function viewLesson($lessonId)
    {
        $data =[];

        try {
            $data = $this->viewService->viewLesson($lessonId);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

}
