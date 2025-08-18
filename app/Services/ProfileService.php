<?php

namespace App\Services;

use App\Http\Resources\PostsResource;
use App\Http\Resources\ProfilesResource;
use App\Models\Post;
use App\Models\Profile;

class ProfileService
{
    public function profile($postId)
    {
        $profile = Profile::query()->find($postId);

        if(!$profile) {
            return [
                'data' => null,
                'message' => 'user not found',
                'status' => 404
            ];
        }

        return [
            'data' => new ProfilesResource($profile),
            'message' => 'Get user profile successfully',
            'status' => 200
        ];
    }
}
