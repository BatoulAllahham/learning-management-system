<?php

namespace App\Http\Controllers;

use App\Http\Requests\FollowUserRequest;
use App\Http\Requests\GetUserFollowRequest;
use App\Http\Requests\UnfollowUserRequest;
use App\Http\Resources\OuterProfileResource;
use App\Jobs\NotificationJob;
use App\Models\User;
use App\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserFollowsController extends Controller
{
    use ApiResponse;

    /**
     * Follow a user.
     */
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


    public function getMyFollowings(Request $request): JsonResponse
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        if (!$currentUser) {
            return $this->apiResponse(null, 'Unauthenticated', 401);
        }

        $perPage = (int) $request->input('per_page', 2);
        $paginated = $currentUser->followings()->with('profile.user')->paginate($perPage);
        $paginated->getCollection()->transform(function ($item) {

            return $item->profile;
        });
        $transformed = $paginated->getCollection()->filter()->values();
        $paginated->setCollection($transformed);

        return response()->json([
            'data' => OuterProfileResource::collection($paginated->getCollection()),
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'per_page'     => $paginated->perPage(),
                'total'        => $paginated->total(),
                'last_page'    => $paginated->lastPage(),
            ],
            'links' => [
                'first' => $paginated->url(1),
                'last'  => $paginated->url($paginated->lastPage()),
                'prev'  => $paginated->previousPageUrl(),
                'next'  => $paginated->nextPageUrl(),
            ],
            'message' => 'Followings retrieved successfully.',
            'status'  => 200
        ]);
    }


    public function getMyFollowers(Request $request): JsonResponse
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        if (!$currentUser) {
            return $this->apiResponse(null, 'Unauthenticated', 401);
        }

        $perPage = (int) $request->input('per_page', 6);

        $paginated = $currentUser->followers()->with('profile.user')->paginate($perPage);

        // Transform items to only include the profile
        $paginated->getCollection()->transform(function ($item) {
            return $item->profile;
        });

        // Filter out null profiles
        $transformed = $paginated->getCollection()->filter()->values();
        $paginated->setCollection($transformed);

        return response()->json([
            'data' => OuterProfileResource::collection($paginated->getCollection()),
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'per_page'     => $paginated->perPage(),
                'total'        => $paginated->total(),
                'last_page'    => $paginated->lastPage(),
            ],
            'links' => [
                'first' => $paginated->url(1),
                'last'  => $paginated->url($paginated->lastPage()),
                'prev'  => $paginated->previousPageUrl(),
                'next'  => $paginated->nextPageUrl(),
            ],
            'message' => 'Your followers retrieved successfully.',
            'status'  => 200
        ]);
    }


    public function getUserFollowings(GetUserFollowRequest $getUserFollowRequest): JsonResponse
    {
        $userId = $getUserFollowRequest->user_id;
        $perPage = $getUserFollowRequest->input('per_page', 6);

        $user = User::with('profile')->find($userId);
        if (!$user) {
            return $this->apiResponse(null, 'User not found.', 404);
        }

        $followings = $user->followings()
            ->with('profile.user')
            ->paginate($perPage);

        $profiles = $followings->getCollection()->pluck('profile')->filter();
        $followings->setCollection($profiles->values());

        return response()->json([
            'data' => OuterProfileResource::collection($followings->getCollection()),
            'meta' => [
                'current_page' => $followings->currentPage(),
                'per_page'     => $followings->perPage(),
                'total'        => $followings->total(),
                'last_page'    => $followings->lastPage(),
            ],
            'links' => [
                'first' => $followings->url(1),
                'last'  => $followings->url($followings->lastPage()),
                'prev'  => $followings->previousPageUrl(),
                'next'  => $followings->nextPageUrl(),
            ],
            'message' => 'Followings retrieved successfully.',
            'status'  => 200
        ]);
    }

    /**
     * Get followers for a specific user with pagination.
     */
    public function getUserFollowers(GetUserFollowRequest $getUserFollowRequest): JsonResponse
    {
        $userId = $getUserFollowRequest->user_id;
        $perPage = $getUserFollowRequest->input('per_page', 15);

        $user = User::with('profile')->find($userId);
        if (!$user) {
            return $this->apiResponse(null, 'User not found.', 404);
        }

        $followers = $user->followers()
            ->with('profile.user')
            ->paginate($perPage);

        $profiles = $followers->getCollection()->pluck('profile')->filter();
        $followers->setCollection($profiles->values());

        return response()->json([
            'data' => OuterProfileResource::collection($followers->getCollection()),
            'meta' => [
                'current_page' => $followers->currentPage(),
                'per_page'     => $followers->perPage(),
                'total'        => $followers->total(),
                'last_page'    => $followers->lastPage(),
            ],
            'links' => [
                'first' => $followers->url(1),
                'last'  => $followers->url($followers->lastPage()),
                'prev'  => $followers->previousPageUrl(),
                'next'  => $followers->nextPageUrl(),
            ],
            'message' => 'Followers retrieved successfully.',
            'status'  => 200
        ]);
    }
}
