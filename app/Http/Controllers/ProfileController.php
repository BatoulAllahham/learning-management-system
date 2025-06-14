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

        $validatedData = $createProfileRequest->validated();
        $validatedData['user_id'] = $user->id;

        $profile = Profile:: create($validatedData);

        return response()->json([
            'message' => 'Profile created successfully',
            'profile' => $profile
        ], 201);
    }

    public function updateAvatar(UpdateAvatarRequest $updateAvatarRequest): JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $profile = Profile::query()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'avatar_url' => null,
                'birth_date' => null,
                'bio' => null,
                'followers_counter' => 0,
                'following_counter' => 0,
                'completed_courses_counter' => 0,
                'experience_points' => 0,
            ]);
        $profile->avatar_url = $updateAvatarRequest->avatar_url;
        $profile->save();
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
                $query->where('username', 'LIKE', "%{$input}%");
            })
            ->with('user')
            ->get();

        return response()->json([
            'profiles' => ProfilesResource::collection($profiles)
        ]);

    }

    public function getMyProfile(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();
        if (!$user)
            return response()->json(['message', 'Unauthenticated'], 401);
        $profile = $user->profile;
        return response()->json(['profile' => new ProfilesResource($profile)], 200);
    }
}

