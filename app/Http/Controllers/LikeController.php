<?php

namespace App\Http\Controllers;

use App\Http\Requests\LikeRequest;
use App\Models\User;
use App\Responses\ApiResponse;

use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    use ApiResponse;

    public function like(LikeRequest $likeRequest)
    {
        /** @var User $user */
        $user = Auth::user();
        $likeableId = $likeRequest->validated('likeable_id');
        $likeableType = $likeRequest->validated('likeable_type');
        $likeable = $likeableType::find($likeableId);
        if (!$likeable)
            return $this->apiResponse(null, 'Likeable resource not found.', 404);

        if ($likeable->likes()->where('user_id', $user->id)->exists())
            return $this->apiResponse(null, 'You have already liked this item.', 409);

        $likeable->likes()->create(['user_id' => $user->id]);
        $likeable->increment('likes_count');
        return $this->apiResponse(
            null,
            'Item liked successfully.',
            200
        );
    }


    public function unlike(LikeRequest $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $likeableId = $request->validated('likeable_id');
        $likeableType = $request->validated('likeable_type');
        $likeable = $likeableType::find($likeableId);
        if (!$likeable) {
            return $this->apiResponse(null, 'Likeable resource not found.', 404);
        }
        $deletedCount = $likeable->likes()->where('user_id', $user->id)->delete();

        if ($deletedCount === 0) {
            return $this->apiResponse(null, 'You have not liked this item.', 404);
        }
        $likeable->decrement('likes_count');
        return $this->apiResponse(
            null,
            'Item unliked successfully.',
            200
        );
    }
}
