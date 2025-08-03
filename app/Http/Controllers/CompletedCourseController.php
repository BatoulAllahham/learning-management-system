<?php

namespace App\Http\Controllers;

use App\Http\Resources\CourseResource;
use App\Responses\ApiResponse;
use Throwable;

class CompletedCourseController extends Controller
{
    use ApiResponse;
    public function completedCourses()
    {

        try {

            $completeCourses  =  auth()->user()->completedCourses()
                ->orderByPivot('created_at', 'desc')->get();

            if($completeCourses->isEmpty()){
                return $this->apiResponse(null, 'No courses completed yet.', 200);
            }

            return $this->apiResponse(
                CourseResource::collection($completeCourses),
                'Get Completed courses successfully',
                200
            );
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }
}
