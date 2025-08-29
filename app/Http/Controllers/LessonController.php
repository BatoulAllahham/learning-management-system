<?php

namespace App\Http\Controllers;

use App\Http\Requests\Lesson\LessonRequest;
use App\Http\Requests\Lesson\UpdateLessonRequest;
use App\Models\Course;
use App\Models\Lesson;
use App\Responses\ApiResponse;
use App\Services\LessonService;
use Throwable;


class LessonController extends Controller
{
    use ApiResponse;

    private $lessonService ;

    public function __construct(LessonService $lessonService)
    {
        $this->lessonService = $lessonService;
    }

    public function getCourseLesson($courseId)
    {
        $data =[];

        try {
            $data = $this->lessonService->getCourseLesson($courseId);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function getLessonDetails($lessonID)
    {
        $data =[];

        try {
            $data = $this->lessonService->getLessonDetails($lessonID);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function createLesson(LessonRequest $request)
    {
        $data =[];

        try {
            $data = $this->lessonService->createLesson($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }


    public function updateLesson(UpdateLessonRequest $request,$lessonId)
    {
        $lesson = Lesson::find($lessonId);
        if(!$lesson){
            return $this->apiResponse(null,'Lesson not found',404);
        }
        $data =[];
        try {
            $data = $this->lessonService->updateLesson($request,$lesson);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function destroy($lessonID)
    {
        $data =[];

        try {
            $data = $this->lessonService->destroy($lessonID);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }











}
