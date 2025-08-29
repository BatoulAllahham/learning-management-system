<?php

namespace App\Services;

use App\Http\Resources\UserResource;
use App\Jobs\SendVerificationCodeJob;
use App\Models\Course;
use App\Models\Profile;
use App\Models\User;
use App\Notifications\VerificationCode;
use Ichtrojan\Otp\Otp;

class UserService
{
    private $otp;
    public function __construct(Otp $otp)
    {
        $this->otp = $otp;
    }
    public function register($request){
        $user = User::create($request->all());
        $code = $this->otp->generate($user->email,'numeric',6,50);
       // SendVerificationCodeJob::dispatch($user,$code);
        $user->notify(new VerificationCode($code->token));
        $token = $user->createToken('auth_token')->plainTextToken;
        Profile::create([
            'user_id' => $user->id,
        ]);
        return [
            'data' =>[
                'user' => new UserResource($user),
                'token' => $token],
            'message'=>'Register and Send verification code successfully',
            'status' => 201
        ];
    }

    public function login($request){
        if(! $token = auth()->attempt($request->only('email', 'password'))){
            return ['data' => null,'message'=>'Password is incorrect','status' => 401];
        }
        $user = User::where('email',$request->email)->first();

        if($user->isBanned){
            return [
                'data' => null,
                'message'=>"Your account has been banned.",
                'status' => 403
            ];
        }

        if (!($request->is('api/login') && $user->role == 'student'||
            $request->is('api/teacher/login') && $user->role == 'teacher' ||
            $request->is('api/admin/login') && $user->role == 'admin'
        )){
            return [
                'data' => null,
                'message'=>'You are not authorized to perform this action.',
                'status' => 403
            ];
        }

        $user->fcm_token = $request->fcm_token;
        $user->save();
        $token = $user->createToken('auth_token')->plainTextToken;
        return [
            'data' => [
                'user' =>new UserResource($user) ,
                'token' => $token
            ],
            'message'=>'Login successfully',
            'status' => 200
        ];
    }

    public function forgetPassword($request)
    {
        $user = User::where('email',$request->email)->first();
        $token = $user->createToken('auth_token')->plainTextToken;
        User::where('id',$user->id)->update(['email_verified_at'=>null]);
        $code = $this->otp->generate($user->email,'numeric',6,50);
        $user->notify(new VerificationCode($code->token));
       // SendVerificationCodeJob::dispatch($user,$code);
        return [
            'data' =>[
                'token' => $token
            ],
            'message' => 'Send verification code successfully',
            'status' => 200
        ];
    }

    public function emailVerification($request){
        $email = auth()->user()->email;
        $otp =  $this->otp->validate($email,$request->code);
        if($otp->status){
            User::where('email',$email)->update(['email_verified_at'=>now()]);
            return ['data' =>null,'message'=>'Verification code successfully','status' => 200];
        }

        return [
            'data' => $otp->status,
            'message'=>'Code is invalid',
            'status' => 401
        ];
    }

    public function resendVerificationCode()
    {
        $user = auth()->user();
        User::where('id',$user->id)->update(['email_verified_at'=>null]);
        $code = $this->otp->generate($user->email,'numeric',6,50);
        $user->notify(new VerificationCode($code->token));
        //SendVerificationCodeJob::dispatch($user,$code);
        return [
            'data' =>null,
            'message' => 'Send verification code successfully',
            'status' => 200
        ];
    }

    public function resetPassword($request)
    {
        $newPassword = bcrypt($request->password);
        User::where('email',auth()->user()->email)->update(['password'=>$newPassword]);
        return [
            'data' =>null,
            'message'=>'Reset password successfully ',
            'status' => 200
        ];

    }

    public function manageBanUser($userId)
    {
        $user = User::find($userId);

        if(!$user) {
            return [
                'data' => null,
                'message' => 'User not found',
                'status' => 404
            ];
        }

            if($user->isBanned !=null){
                User::query()->where('id',$userId)->update(['isBanned' => null]);
                return [
                    'data' => null,
                    'message'=>'User has been unbanned successfully',
                    'status' => 200
                ];
            }

            User::query()->where('id',$userId)->update(['isBanned' => now()]);


            return [
                'data' => null,
                'message'=>'User has been banned successfully',
                'status' => 200
            ];

    }

    public function destroy()
    {
        $user = auth()->user();

        if($user->role == 'teacher')
        {
            Course::query()->where('teacher_id', $user->id)->update(['deleted_at' => now()]);
            $user->update([
                'username' => 'Nx Academy',
                'email' => "NxAcademy$user->id@gmail.com",
                'password' =>bcrypt("555555"),
            ]);

        }else{

            $user->update([
                'username' => 'Delete Account',
                'email' => "deleteAccount$user->id@gmail.com",
                'password' =>bcrypt("666666"),
                'deleted_at' => now()
            ]);
        }

        $user->fcm_token = null;
        $user->tokens()->delete();
        $user->save();

        $user->profile->update([
            'avatar_url' => null,
            'birth_date' => null,
        ]);


        return [
            'data' => null,
            'message' => 'User deleted successfully',
            'status' => 200
        ];
    }
}
