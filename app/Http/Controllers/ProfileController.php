<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetUserProfile;
use App\Http\Requests\Profile\CreateProfileRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Http\Resources\OuterProfileResource;
use App\Http\Resources\ProfilesResource;
use App\Models\Profile;
use App\Models\User;
use App\Responses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;
use Throwable;


class ProfileController extends Controller
{
    use ApiResponse;

    public function createProfile(CreateProfileRequest $createProfileRequest): JsonResponse
    {
        $data = [];
        try {
            /** @var User $user */
            $user = auth()->user();

            $validatedData = $createProfileRequest->validated();
            $validatedData['user_id'] = $user->id;

            $profile = Profile:: create($validatedData);
            return $this->apiResponse($data,'created successfully',201);

        } catch (Throwable $throwable) {
            return $this->apiResponse(null, $throwable->getMessage(), 500);

        }

    }

    public function updateProfile(UpdateProfileRequest $updateProfileRequest): JsonResponse
    {
        $data = [];
        try {
            /** @var User $user */
            $user = auth()->user();
            $profile = $user->profile();
            $profile->update($updateProfileRequest->validated());
            return $this->apiResponse($data['data'], $data['message'], $data['status']);
        } catch (Throwable $throwable) {
            return $this->apiResponse(null, $throwable->getMessage(), 500);
        }

    }

    public function searchProfile(Request $request): JsonResponse
    {

        $input = $request->input('input_data');
        $profiles = Profile::query()
            ->where('bio', 'LIKE', "%$input%")
            ->orWhereHas('user', function (Builder $query) use ($input) {
                $query->where('username', 'LIKE', "%{$input}%");
            })
            ->with('user')
            ->get();

        return response()->json([
            'profiles' => OuterProfileResource::collection($profiles)
        ]);

    }


    public function getUserProfile(GetUserProfile $getUserProfile):JsonResponse
    {
        /** @var User $user */
        $userId =$getUserProfile->user_id;
        $user = User::query()->find($userId);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        $profile = $user->profile()->with('user')->first();
        if (!$profile) {
            return response()->json(['message' => 'Profile not found for this user'], 404);
        }
        return response()->json(['profile' => new ProfilesResource($profile)], 200);
    }



    public function getMyProfile(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();
        if (!$user)
            return response()->json(['message', 'Unauthenticated'], 401);
        $profile = $user->profile()->with('user')->first();
        return response()->json(['profile' => new ProfilesResource($profile)], 200);
    }




}

