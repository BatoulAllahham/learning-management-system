<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Responses\ApiResponse;
use App\Services\StatisticsService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;use Throwable;
class StatisticsController extends Controller
{
    use ApiResponse;

    private $statisticsService;

    public function __construct(StatisticsService $statisticsService)
    {
        $this->statisticsService = $statisticsService;
    }

    public function teacherCourseStatistics(Request $request)
    {
        $data =[];
        try {
            $data = $this->statisticsService->teacherCourseStatistics($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function teacherEarningsStatistics(Request $request)
    {
        $data =[];
        try {
            $data = $this->statisticsService->teacherEarningsStatistics($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function teacherLessonStatistics(Request $request)
    {
        $data =[];
        try {
            $data = $this->statisticsService->teacherLessonStatistics($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }



    public function teacherFollowersStatistics(Request $request)
    {
        $data =[];
        try {
            $data = $this->statisticsService->teacherFollowersStatistics($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }



    public function usersStatistics(Request $request)
    {
        $data =[];
        try {
            $data = $this->statisticsService->usersStatistics($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }


    public function categoriesStatistics(Request $request)
    {
        $data =[];
        try {
            $data = $this->statisticsService->categoriesStatistics($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }


    public function subscriptionStatistics(Request $request)
    {
        $data =[];
        try {
            $data = $this->statisticsService->subscriptionStatistics($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

}
