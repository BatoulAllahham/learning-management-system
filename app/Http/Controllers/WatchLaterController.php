<?php

namespace App\Http\Controllers;

use App\Responses\ApiResponse;
use App\Services\WatchLaterService;
use Illuminate\Http\Request;
use Throwable;

class WatchLaterController extends Controller
{
    use ApiResponse;
    private $watchLaterService;

    public function __construct(WatchLaterService $watchLaterService){
        $this->watchLaterService = $watchLaterService;
    }
    public function manageWatchLater($course_id)
    {
        $data =[];

        try {
            $data = $this->watchLaterService->manageWatchLater($course_id);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function getFavoriteCourses()
    {
        $data =[];

        try {
            $data = $this->watchLaterService->getWatchLaterCourses();
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }
}
