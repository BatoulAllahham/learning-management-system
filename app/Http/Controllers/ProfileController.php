<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\CreateProfileRequest;
use App\Http\Requests\Profile\UpdateAvatarRequest;
use App\Http\Resources\ProfilesResource;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;


class ProfileController extends Controller
{

    public function createProfile(CreateProfileRequest $createProfileRequest): JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $profile = Profile:: create([
            'user_id' => $user->id,
            'avatar_url' => $createProfileRequest->avatar_url,
            'birth_date' => $createProfileRequest->birth_date,
            'bio' => $createProfileRequest->bio,
        ]);

        return response()->json([
            'message' => 'Profile created successfully',
            'profile' => $profile
        ], 201);
    }

    public function updateAvatar(UpdateAvatarRequest $updateAvatarRequest): JsonResponse
    {    /** @var User $user */
        $user = auth()->user();
        $user->avatar_url = $updateAvatarRequest->avatar_url;
        $user->save();
        return response()->json([
            'message' => 'Avatar updated successfully',
            'avatar_url' => $user->avatar_url,
            200
        ]);
    }

    public function searchProfile(Request $request): JsonResponse
    {

        $input = $request->input('input_data');
        $profiles = Profile::query()
            ->where('bio', 'LIKE', "%$input%")
            ->orWhereHas('user', function (Builder $query) use ($input) {
                $query->where('name', 'LIKE', "%{$input}%");
            })
            ->with('user');

        return response()->json([
            'profiles' => ProfilesResource::collection($profiles)
        ]);

    }

    public function getMyProfile(Request $request): JsonResponse
    {    /** @var User $user */
        $user = auth()->user();
        if (!$user)
            return response()->json(['message', 'Unauthenticated'], 401);
        $profile = $user->profile;
        return response()->json(['profile' => new ProfilesResource($profile)], 200);
    }
}

