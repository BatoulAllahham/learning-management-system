<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfilesResource extends JsonResource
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
            'user_id' => $this->user_id,
            'posts_count' => $this->user ? $this->user->posts()->count() : 0,
            'courses_count' => $this->user ? $this->user->courses()->count() : 0,
            'followers_counter' => $this->followers_counter,
            'following_counter' => $this->following_counter,
            'completed_courses_counter' => $this->completed_courses_counter,
            'experience_points' => $this->experience_points,
            'avatar_url' => $this->avatar_url,
            'birth_date' => $this->birth_date,
            'bio' => $this->bio,

            'user' => new UserResource($this->whenLoaded('user')),
            'categories' => $this->whenLoaded('user', function () {

                return CategoryResource::collection($this->user->categories);
            }),
        ];
    }
}
