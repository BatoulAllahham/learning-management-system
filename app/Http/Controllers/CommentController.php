<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteCommentRequest;
use App\Http\Requests\GetRepliesRequest;
use App\Http\Requests\IndexCommentsRequest;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\User;
use App\Responses\ApiResponse;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    use ApiResponse;

    public function storeComment(StoreCommentRequest $storeCommentRequest) //comments include comments and replies
    {
        /** @var User $commenter */
        $commenter = Auth::user();
        $validatedData = $storeCommentRequest->validated();
        $validatedData['user_id'] = $commenter->id;
        $commentable = ($validatedData['commentable_type'])::query()->find($validatedData['commentable_id']);
        if (!$commentable) {
            return $this->apiResponse(null, 'Commentable resource not found.', 404);
        }
        $comment = $commentable->comments()->create($validatedData);
        $commentable->increment('comments_count');
        $comment->load('user.profile','replies.user.profile');
        return $this->apiResponse(
            new CommentResource($comment),
            'Comment created successfully.',
            201
        );
    }


    public function index(IndexCommentsRequest $indexCommentsRequest)
    {

        $validatedData = $indexCommentsRequest->validated();
        $commentableId = $validatedData['commentable_id'];
        $commentableType = $validatedData['commentable_type'];
        $perPage = $validatedData['per_page'] ?? 15;
        $commentable = $commentableType::query()->find($commentableId);

        if (!$commentable) {
            return $this->apiResponse(null, 'Commentable resource not found.', 404);
        }

        $comments = $commentable->comments()
            ->whereNull('comment_parent_id')
            ->with(['user.profile', 'replies.user.profile'])
            ->latest()
            ->paginate($perPage);

        return $this->apiResponse(
            CommentResource::collection($comments),
            'Comments retrieved successfully.',
            200
        );
    }


    public function updateComment(UpdateCommentRequest $updateCommentRequest)
    {
        $commentId = $updateCommentRequest->validated('comment_id');
        /** @var Comment $comment */
        $comment = Comment::query()->find($commentId);
        if (!$comment) {
            return $this->apiResponse(null, 'Comment not found.', 404);
        }
        /** @var User $currentUser */
        $currentUser = Auth::user();
        if ($currentUser->id !== $comment->user_id) {
            return $this->apiResponse(null, 'You are not authorized to update this comment.', 403);
        }
        $validatedData = $updateCommentRequest->except('comment_id');
        $comment->update($validatedData);
        $comment->load('user.profile','replies.user.profile');

        return $this->apiResponse(
            new CommentResource($comment),
            'Comment updated successfully.',
            200
        );

    }


    public function destroy(DeleteCommentRequest $deleteCommentRequest)
    {
        $commentId = $deleteCommentRequest->validated('comment_id');
        /** @var Comment $comment */
        $comment = Comment::query()->find($commentId);
        if (!$comment) {
            return $this->apiResponse(null, 'Comment not found.', 404);
        }
        /** @var User $currentUser */
        $currentUser = Auth::user();
        if ($currentUser->id !== $comment->user_id) {
            return $this->apiResponse(null, 'You are not authorized to delete this comment.', 403);
        }
        $totalCommentsToDelete = 1 + $comment->replies()->count();
        $comment->commentable->decrement('comments_count', $totalCommentsToDelete);
        $comment->delete();
        return $this->apiResponse(null, 'Comment deleted successfully.', 200);

    }


}
