<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OuterProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        if($request->ratings_course_id){
            return ([
                'id'=>$this->id,
                'user_id'=>$this->user_id,
                'username' => $this->user->username,
                'avatar_url' => $this->avatar_url,
                'rating' => $this->user->ratings->where('course_id',$request->ratings_course_id)->first()->rating,
            ]);
        }

        return ([
            'id'=>$this->id,
            'user_id'=>$this->user_id,
            'username' => $this->user->username,
            'avatar_url' => $this->avatar_url,
        ]);
    }
}
