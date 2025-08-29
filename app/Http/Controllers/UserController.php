<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\EmailVerificationRequest;
use App\Http\Requests\User\ForgetPasswordRequest;
use App\Http\Requests\User\LoginRequest;
use App\Http\Requests\User\RegisterRequest;
use App\Http\Requests\User\ResetPasswordRequest;
use App\Responses\ApiResponse;
use App\Services\UserService;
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
            $user = auth()->user();
            $user->fcm_token = null;
            $user->tokens()->delete();
            $user->save();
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


    public function manageBanUser($userId)
    {
        $data = [];
        try {
            $data = $this->userService->manageBanUser($userId);
            return $this->apiResponse($data['data'], $data['message'], $data['status']);
        } catch (Throwable $throwable) {
            return $this->apiResponse(null, $throwable->getMessage(), 500);
        }
    }

    public function destroy()
    {
        $data = [];
        try {
            $data = $this->userService->destroy();
            return $this->apiResponse($data['data'], $data['message'], $data['status']);
        } catch (Throwable $throwable) {
            return $this->apiResponse(null, $throwable->getMessage(), 500);
        }
    }




}
