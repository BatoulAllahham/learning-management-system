<?php

namespace App\Http\Controllers;

use App\Http\Requests\FollowUserRequest;
use App\Http\Requests\GetUserFollowRequest;
use App\Http\Requests\UnfollowUserRequest;
use App\Http\Resources\OuterProfileResource;
use App\Jobs\NotificationJob;
use App\Models\User;
use App\Responses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class UserFollowsController extends Controller
{
    use ApiResponse;



    public function followUser(FollowUserRequest $followUserRequest)
    {

        /** @var User $followingUser */
        $followingUser = Auth::user();
        $followedUserId = $followUserRequest->validated('followed_user_id');

        /** @var User|null $followedUser */
        $followedUser = User::query()->find($followedUserId);
        if (!$followedUser) {
            return $this->apiResponse(null, 'User not found.', 404);
        }

        if ($followingUser->isFollowing($followedUser)) {
            return $this->apiResponse(null, 'You are already following this user.', 409);
        }

        DB::transaction(function () use ($followingUser, $followedUser) {
            $followingUser->followings()->attach($followedUser->id);

            $followingUser->profile?->increment('following_counter');
            $followedUser->profile?->increment('followers_counter');
        });

        NotificationJob::dispatch(
            collect([$followedUser]),
            'new_follower',
            'NEXORA Academy–New follower',
            " You have been followed by ".$followingUser->username,
            $followingUser->id
        );

        return $this->apiResponse(
            null,
            'User followed successfully.',
            200
        );

    }


    public function unfollowUser(UnfollowUserRequest $unfollowUserRequest)
    {
        /** @var User $unfollowingUser */
        $unfollowingUser = Auth::user();
        $userToUnfollowId = $unfollowUserRequest->validated('unfollowed_user_id');

        /** @var User|null $userToUnfollow */
        $userToUnfollow = User::query()->find($userToUnfollowId);

        if (!$userToUnfollow) {
            return $this->apiResponse(null, 'User not found.', 404);
        }

        if (!$unfollowingUser->isFollowing($userToUnfollow)) {
            return $this->apiResponse(null, 'User is not in your followed list.', 404);
        }

        DB::transaction(function () use ($unfollowingUser, $userToUnfollow) {
            $detachedCount = $unfollowingUser->followings()->detach($userToUnfollow->id);

            if ($detachedCount > 0) {
                $unfollowingUser->profile?->decrement('following_counter');
                $userToUnfollow->profile?->decrement('followers_counter');
            }
        });

        return $this->apiResponse(
            null,
            'User unfollowed successfully.',
            200
        );
    }


    public function getMyFollowings(Request $request)
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        if (!$currentUser)
            return $this->apiResponse(null, 'Unauthenticated', 401);

        $perPage = $request->input('per_page', 6);


        $myFollowings = $currentUser->followings()->with('profile.user')->paginate($perPage);
        $profiles = $myFollowings->getCollection()->pluck('profile')->filter();


        return $this->apiResponse(
            OuterProfileResource::collection($profiles),
            'followed users retrieved successfully.',
            200
        );
    }


    public
    function getMyFollowers(Request $request)
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        if (!$currentUser)
            return $this->apiResponse(null, 'Unauthenticated', 401);
        $perPage = $request->input('per_page', 6);

        $myFollowers = $currentUser->followers()->with('profile.user')->paginate($perPage);
        $profiles = $myFollowers->getCollection()->pluck('profile')->filter();

        return $this->apiResponse(
            OuterProfileResource::collection($profiles),
            'Your followers retrieved successfully.',
            200
        );
    }


    public function getUserFollowings(GetUserFollowRequest $getUserFollowRequest)
    {
        $userId = $getUserFollowRequest->user_id;
        $perPage = $getUserFollowRequest->input('per_page', 6);
        $user = User::with('profile')->find($userId);
        if (!$user) {
            return $this->apiResponse(null, 'User not found.', 404);
        }
        $followings = $user->followings()->with('profile.user')->paginate($perPage);
        $profiles = $followings->getCollection()->pluck('profile')->filter();

        return $this->apiResponse(
            OuterProfileResource::collection($profiles),
            'Followed retrieved successfully.',
            200
        );
    }

    public
    function getUserFollowers(GetUserFollowRequest $getUserFollowRequest)
    {
        $userId = $getUserFollowRequest->user_id;
        $perPage = $getUserFollowRequest->input('per_page', 15);

        $user = User::with('profile')->find($userId);

        if (!$user) {
            return $this->apiResponse(null, 'User not found.', 404);
        }
        $followers = $user->followers()->with('profile.user')->paginate($perPage);
        $profiles = $followers->getCollection()->pluck('profile')->filter();


        return $this->apiResponse(
            OuterProfileResource::collection($profiles),
            "Followers retrieved successfully.",
            200
        );
    }


}
