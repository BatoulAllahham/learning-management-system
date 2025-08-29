<?php

namespace App\Http\Resources;

use Carbon\Carbon;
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
        if($request->is('api/lesson/details/*') && auth()->user()->role=='student'){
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
                'likes_count' => $this->likes->count(),
                'comment_count' => $this->comments->count(),
                'is_viewed' => auth()->user()->viewLesson()->where('lesson_id',$this->id)->exists() ? true : false,
                'is_liked' => auth()->user()->likes()->where('likeable_type','App\Models\Lesson')
                    ->where('likeable_id',$this->id)->exists() ? true : false,
                'deleted_at' => Carbon::parse($this->deleted_at)
            ];
        }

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
                'likes_count' => $this->likes->count(),
                'comment_count' => $this->comments->count(),
                'report_count' => $this->reports->count(),
                'deleted_at' => Carbon::parse($this->deleted_at)
            ];
        }



        return [
            'id' => $this->id,
            'title' => $this->title,
            'image_url' => $this->image_url,
            'video_duration' => gmdate('H:i:s', $this->video_duration),
            'is_free' => $this->is_free,
            'is_viewed' => auth()->user()->viewLesson()->where('lesson_id',$this->id)->exists() ? true : false,
            'deleted_at' => Carbon::parse($this->deleted_at)
        ];
    }
}

