<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlockUserRequest;
use App\Http\Requests\UnblockUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Responses\ApiResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


class UserBlocksController extends Controller
{
    use ApiResponse;


    public function blockUser(BlockUserRequest $blockUserRequest)
    {

        /** @var User $blockingUser */
        $blockingUser = Auth::user();
        $blockedUserId = $blockUserRequest->validated('blocked_user_id');

        /** @var User $blockedUser */
        $blockedUser = User::query()->find($blockedUserId);
        if ($blockingUser->hasBlocked($blockedUser)) {
            return $this->apiResponse(null, 'User is already blocked.', 409);
        }

        $blockingUser->blocks()->attach($blockedUserId);
        return $this->apiResponse([
            'blocking_user_id' => $blockingUser->id,
            'blocked_user_id' => $blockedUser->id
        ],
            'User blocked successfully.',
            200);


    }


    public function unblockUser(UnblockUserRequest $unblockUserRequest)
    {
        /** @var User $unblockingUser */
        $unblockingUser = Auth::user();
        $userToUnblockId = $unblockUserRequest->validated('unblocked_user_id');

        /** @var User $userToUnblock */
        $userToUnblock = User::query()->find($userToUnblockId);
        if (!$unblockingUser->isFollowing($userToUnblock))
            return $this->apiResponse(null, 'User is not in your blocked list.', 404);

        $detachedCount = $unblockingUser->blocks()->detach($userToUnblock->id);
        if ($detachedCount > 0) {
            return $this->apiResponse(
                [
                    'unblocking_user_id' => $unblockingUser->id,
                    'unblocked_user_id' => $userToUnblock->id
                ],
                'User unblocked successfully.',
                200
            );
        } else
            return $this->apiResponse(null, 'Could not unblock user (relationship not found).', 400);

    }


    public function getBlockedUsers(Request $request)
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        $perPage = $request->input('per_page', 15);

        $blockedUsers = $currentUser->blocks()->paginate($perPage);

        return $this->apiResponse(
            UserResource::collection($blockedUsers),
            'Blocked users retrieved successfully.',
            200
        );

    }


}
