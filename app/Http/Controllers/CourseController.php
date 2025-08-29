<?php

namespace App\Http\Controllers;

use App\Http\Requests\Course\CreateCourseRequest;
use App\Http\Requests\Course\GetCoursesRequest;
use App\Http\Requests\Course\searchCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Http\Requests\reviewCourseRequest;
use App\Models\Course;
use App\Responses\ApiResponse;
use App\Services\CourseService;
use Throwable;


class CourseController extends Controller
{
    use ApiResponse;
    private $courseService ;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    public function getCourses(GetCoursesRequest $request)
    {
        $data =[];
        try {
            $data = $this->courseService->getCourses($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function getCourseDetails($courseID)
    {
        $data =[];
        try {
            $data = $this->courseService->getCourseDetails($courseID);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }


    public function createCourse(CreateCourseRequest $request)
    {
        $data =[];

        try {
            $data = $this->courseService->createCourse($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }


    public function updateCourse(UpdateCourseRequest $request,$courseId)
    {
        $course = Course::find($courseId);
        if(!$course){
            return $this->apiResponse(null,'Course not found',404);
        }
        $data =[];
        try {
            $data = $this->courseService->updateCourse($request,$course);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function searchCourse(searchCourseRequest $request)
    {
        $data =[];
        try {
            $data = $this->courseService->searchCourse($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }


    public function reviewCourse(reviewCourseRequest $request,$courseID)
    {
        $data =[];
        try {
            $data = $this->courseService->reviewCourse($request,$courseID);
            return $this->apiResponse( $data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function destroy($courseID)
    {
        $data =[];
        try {
            $data = $this->courseService->destroy($courseID);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }


}
