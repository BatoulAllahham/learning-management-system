<?php

namespace App\Http\Controllers;

use App\Http\Requests\RatingRequest;
use App\Responses\ApiResponse;
use App\Services\RatingService;
use Illuminate\Http\Request;
use Throwable;

class RatingController extends Controller
{
    use ApiResponse;
    private $ratingService ;

    public function __construct(RatingService $ratingService)
    {
        $this->ratingService = $ratingService;
    }

    public function addRatingCourse(RatingRequest $request,$courseId)
    {
        $data =[];

        try {
            $data = $this->ratingService->addRatingCourse($courseId,$request->rating);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function getCourseRating($courseId)
    {
        $data =[];

        try {
            $data = $this->ratingService->getCourseRating($courseId);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }
}
