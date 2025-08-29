<?php

namespace App\Http\Resources;

use App\Models\Course;
use App\Models\User;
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

        $courses_id = $this->user->subscriptions()
            ->where('platform_earning', '<', 0)->pluck('course_id')->toArray();

        $previous_point_payments = Course::whereIn('id',$courses_id)->sum('price') * 2;
        $total_points = auth()->user()->viewLesson()->count() * 20;
        $current_points = $total_points - $previous_point_payments;


        if($this->user->role == 'teacher'){
            return ([
                'id'=>$this->id,
                'user_id'=>$this->user_id,
                'username' => $this->user->username,
                'email' => $this->user->email,
                'followers_counter' => $this->user->followers->count(),
                'posts_count' => $this->user ? $this->user->posts()->count() : 0,
                'courses_count' => $this->user ? $this->user->courses()->count() : 0,
                'avatar_url' => $this->avatar_url,
                'birth_date' => $this->birth_date,
                'bio' => $this->bio,
                'categories' => $this->whenLoaded('user', function () {
                    return CategoryResource::collection($this->user->categories);
                }),
                'role' => $this->user->role

            ]);
        }

        if($this->user->role  == 'admin'){
            return ([
                'id'=>$this->id,
                'user_id'=>$this->user_id,
                'username' => $this->user->username,
                'email' => $this->user->email,
                'avatar_url' => $this->avatar_url,
                'birth_date' => $this->birth_date,
                'bio' => $this->bio,
                'categories' => $this->whenLoaded('user', function () {
                    return CategoryResource::collection($this->user->categories);
                }),
                'role' => $this->user->role
            ]);

        }

        if(auth()->user()->id == $this->user->id ){
            return ([
                'id'=>$this->id,
                'user_id'=>$this->user_id,
                'username' => $this->user->username,
                'email' => $this->user->email,
                'followers_counter' => $this->user->followers->count(),
                'following_counter' => $this->user->followings->count(),
                'completed_courses_counter' => $this->user->completedCourses->count(),
                'total_points' => $total_points,
                'current_points' => (int) $current_points,
                'avatar_url' => $this->avatar_url,
                'birth_date' => $this->birth_date,
                'bio' => $this->bio,
                'categories' => $this->whenLoaded('user', function () {
                    return CategoryResource::collection($this->user->categories);
                }),
                'role' => $this->user->role
            ]);

        }

        return ([
            'id'=>$this->id,
            'user_id'=>$this->user_id,
            'username' => $this->user->username,
            'email' => $this->user->email,
            'followers_counter' => $this->user->followers->count(),
            'following_counter' => $this->user->followings->count(),
            'completed_courses_counter' => $this->user->completedCourses->count(),
            'total_points' => $total_points,
            'avatar_url' => $this->avatar_url,
            'birth_date' => $this->birth_date,
            'bio' => $this->bio,
            'categories' => $this->whenLoaded('user', function () {
                return CategoryResource::collection($this->user->categories);
            }),
            'role' => $this->user->role

        ]);
    }
}
