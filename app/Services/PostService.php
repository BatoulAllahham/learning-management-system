<?php

namespace App\Services;

use App\Http\Resources\PostsResource;
use App\Models\Post;

class PostService
{
    public function post($postId)
    {
        $post = Post::query()->find($postId);

        if(!$post) {
            return [
              'data' => null,
              'message' => 'Post not found',
                'status' => 404
            ];
        }

        return [
            'data' => new PostsResource($post),
            'message' => 'Get post successfully',
            'status' => 200
        ];
    }
}
