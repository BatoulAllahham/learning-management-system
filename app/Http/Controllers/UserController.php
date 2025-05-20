<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmailVerificationRequest;
use App\Http\Requests\ForgetPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Responses\ApiResponse;
use App\Services\UserService;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;
use Throwable;

class UserController extends Controller
{
    use ApiResponse;
    private $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    public function register(RegisterRequest $request){
        $data =[];
        try {
            if ($request->is('api/teacher/register')) $request->merge(['role' => 'teacher']);;
            $data = $this->userService->register($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function login(LoginRequest $request){
        $data =[];
        try {
            $data = $this->userService->login($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function logout(){
        try {
            auth()->user()->tokens()->delete();
            return $this->apiResponse(null,'Logout successfully',200);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function forgetPassword(ForgetPasswordRequest $request){
        $data =[];
        try {
            $data = $this->userService->forgetPassword($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function emailVerification(EmailVerificationRequest $request){
        $data =[];
        try {
            $data = $this->userService->emailVerification($request);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function resendVerificationCode()
    {
        $data = [];
        try {
            $data = $this->userService->resendVerificationCode();
            return $this->apiResponse($data['data'], $data['message'], $data['status']);
        } catch (Throwable $throwable) {
            return $this->apiResponse(null, $throwable->getMessage(), 500);
        }
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $data = [];
        try {
                $data = $this->userService->resetPassword($request);
            return $this->apiResponse($data['data'], $data['message'], $data['status']);
        } catch (Throwable $throwable) {
            return $this->apiResponse(null, $throwable->getMessage(), 500);
        }
    }



}
