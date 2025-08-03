<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if(
            $request->is('api/lesson/details/*') ||
            $request->is('api/lesson/create') ||
            $request->is('api/lesson/update/*') ||
            $request->is('api/course/create') ||
            $request->is('api/notification/read/*')
        ) {
            return [
                'id' => $this->id,
                'course' => [
                    'id' => $this->course->id,
                    'title' => $this->course->title,
                ],
                'title' => $this->title,
                'image_url' => $this->image_url,
                'video_url' => $this->video_url,
                'video_duration' => gmdate('H:i:s', $this->video_duration),
                'description' =>$this->description,
                'is_free' => $this->is_free,
                'views_count' => $this->views->count(),
                'likes_count' => 0,
                'comment_count' => 0,
                'is_viewed' => auth()->user()->viewLesson()->where('lesson_id',$this->id)->exists() ? true : false,
            ];
        }

        return [
            'id' => $this->id,
            'title' => $this->title,
            'image_url' => $this->image_url,
            'video_duration' => gmdate('H:i:s', $this->video_duration),
            'is_free' => $this->is_free,
            'is_viewed' => auth()->user()->viewLesson()->where('lesson_id',$this->id)->exists() ? true : false,
        ];
    }
}

