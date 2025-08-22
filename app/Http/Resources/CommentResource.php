<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'content' => $this->content,
            'likes_count' => $this->likes->count(),
            'is_liked' => auth()->check()
                ? $this->likes()
                    ->where('user_id', auth()->id())
                    ->exists()
                : false,

            'created_at' => $this->created_at ? $this->created_at->toDateTimeString() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toDateTimeString() : null,
            'user_id' => $this->user_id,
            'commentable_id' => $this->commentable_id,
            'commentable_type' => $this->commentable_type,
            'comment_parent_id' => $this->comment_parent_id,

            'author' => $this->whenLoaded('user', function () {
                return [
                    'username' => $this->user->username,
                    'avatar_url' => $this->user->profile->avatar_url ?? null,
                ];
            }),

            'replies' => CommentResource::collection($this->whenLoaded('replies')),
        ];
    }
}
