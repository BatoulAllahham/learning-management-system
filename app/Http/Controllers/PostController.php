<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreatePostRequest;
use App\Http\Requests\DeletePostRequest;
use App\Http\Requests\GetTeacherPostsRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostsResource;
use App\Jobs\NotificationJob;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class PostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 10);
        $posts = Post::query()
            ->with(['user', 'comments.user'])
            ->latest()
            ->paginate($perPage);
        return PostsResource::collection($posts)
            ->response();
    }

    public function getTeacherPosts(GetTeacherPostsRequest $getTeacherPostsRequest): JsonResponse
    {
        $teacherId = $getTeacherPostsRequest->validated('user_id');
        $perPage = $getTeacherPostsRequest->validated('per_page', 15);
        $posts = Post::query()
            ->where('user_id', $teacherId)
            ->with(['user', 'comments.user'])
            ->withCount('comments')
            ->latest()
            ->paginate($perPage);

        return PostsResource::collection($posts)
            ->response()
            ->setStatusCode(200);
    }


    public function store(CreatePostRequest $createPostRequest): JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();

        $validatedData = $createPostRequest->validated();
        $validatedData['user_id'] = $user->id;

        $post = Post::create($validatedData);


        NotificationJob::dispatch(
            $user->followers,
            'new_post',
            'NEXORA Academy–New post',
            $user->username." has added new post .",
            $post->id
        );

        return response()->json([
            'message' => 'created successfully',
            'post' => $post
        ], 201);
    }


    public function update(UpdatePostRequest $updatePostRequest): JsonResponse
    {
        $postId = $updatePostRequest->validated('post_id');
        $post = Post::query()->findOrFail($postId);

        $validatedData = $updatePostRequest->except('post_id');
        $post->update($validatedData);


        return response()->json([
            'message' => 'Post updated successfully.',
            'post' => new PostsResource($post->load('user')),
        ], 200);

    }

    public function destroy(DeletePostRequest $deletePostRequest): JsonResponse
    {

        $postId = $deletePostRequest->validated('post_id');
        $post = Post::query()->findOrFail($postId);
        $post->delete();
        return response()->json(['message' => 'Post deleted successfully.'], 200);
    }


}
