<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubscribeRequest;
use App\Responses\ApiResponse;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Throwable;

class SubscriptionController extends Controller
{
    use ApiResponse;

    private $SubscriptionService ;

    public function __construct(SubscriptionService $SubscriptionService)
    {
        $this->SubscriptionService = $SubscriptionService;
    }
    public function SubscribeCourse(SubscribeRequest $request)
    {
        $data =[];

        try {
            $data = $this->SubscriptionService->subscribeCourse($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function myPayments()
    {
        $data =[];

        try {
            $data = $this->SubscriptionService->myPayments();
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function getOngoingCourses()
    {
        $data =[];

        try {
            $data = $this->SubscriptionService->getOngoingCourses();
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }


    public function handleWebhook(Request $request)
    {
        return $this->SubscriptionService->handleWebhook($request);
    }
}
