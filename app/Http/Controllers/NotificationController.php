<?php

namespace App\Http\Controllers;

use App\Responses\ApiResponse;
use App\Services\CourseService;
use App\Services\LessonService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Throwable;

class NotificationController extends Controller
{
    use ApiResponse;
    private $notificationService;
    public function __construct(NotificationService $notificationService) {
        $this->notificationService = $notificationService;
    }

    public function getNotifications()
    {
        $data =[];
        try {
            $data = $this->notificationService->getNotifications();
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function readNotification($notificationId)
    {
        $data =[];
        try {
            $data = $this->notificationService->readNotification($notificationId);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function markAllAsRead()
    {
        $data =[];
        try {
            $data = $this->notificationService->markAllAsRead();
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }


    public function destroy($notificationId)
    {
        $data =[];
        try {
            $data = $this->notificationService->destroy($notificationId);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }



}
