<?php

namespace App\Http\Controllers;

use App\Http\Requests\FollowUserRequest;
use App\Http\Requests\UnfollowUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Responses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class UserFollowsController extends Controller
{
    use ApiResponse;


    public function followUser(FollowUserRequest $followUserRequest)
    {

        /** @var User $followingUser */
        $followingUser = Auth::user();
        $followedUserId = $followUserRequest->validated('followed_user_id');

        /** @var User $followedUser */
        $followedUser = User::query()->find($followedUserId);


        if ($followingUser->isFollowing($followedUser)) {
            return $this->apiResponse(null, 'You are already following this user.', 409);
        }


        $followingUser->followings()->attach($followedUser->id);
        $followingUser->increment('following_counter');
        $followedUser->increment('followers_counter');

        return $this->apiResponse(
            [
                'follower_id' => $followingUser->id,
                'followed_id' => $followedUser->id
            ],
            'User followed successfully.',
            200
        );

    }


    public function unfollowUser(UnfollowUserRequest $unfollowUserRequest)
    {
        /** @var User $unfollowingUser */
        $unfollowingUser = Auth::user();
        $userToUnfollowId = $unfollowUserRequest->validated('unfollowed_user_id');

        /** @var User $userToUnfollow */
        $userToUnfollow = User::query()->find($userToUnfollowId);
        if (!$unfollowingUser->isFollowing($userToUnfollow))
            return $this->apiResponse(null, 'User is not in your followed list.', 404);

        $detachedCount = $unfollowingUser->followings()->detach($userToUnfollow->id);
        if ($detachedCount > 0) {
            $unfollowingUser->decrement('following_counter');
            $userToUnfollow->decrement('followers_counter');
            return $this->apiResponse(
                [
                    'unfollowing_user_id' => $unfollowingUser->id,
                    'unfollowed_user_id' => $userToUnfollow->id
                ],
                'User unfollowed successfully.',
                200
            );
        } else
            return $this->apiResponse(null, 'Could not unfollow user (relationship not found).', 400);

    }



    public function getFollowingUsers (Request $request)
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        $perPage = $request->input('per_page', 15);

        $myFollowings = $currentUser->followings()->paginate($perPage);

        return $this->apiResponse(
            UserResource::collection($myFollowings),
            'followed users retrieved successfully.',
            200
        );
    }


    public function getFollowerUsers(Request $request)
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        $perPage = $request->input('per_page', 15);

        $myFollowers = $currentUser->followers()->paginate($perPage);

        return $this->apiResponse(
            UserResource::collection($myFollowers),
            'Your followers retrieved successfully.',
            200
        );
    }


}
