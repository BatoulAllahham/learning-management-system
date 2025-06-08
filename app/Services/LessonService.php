<?php

namespace App\Services;

use App\Http\Resources\LessonResource;
use App\Models\Course;
use App\Models\Lesson;

class LessonService
{
    public function getCourseLesson($course)
    {
        $lessons = $course->lessons()->orderByDesc('is_free')->get() ;

        if($lessons->isEmpty())
            return [
                'data' =>null,
                'message' => 'This course currently has no lessons.',
                'status' =>200
            ];

        return [
            'data' => LessonResource::collection($lessons),
            'message' => 'Get lessons successfully',
            'status' => 200
            ];
    }

    public function getLessonDetails($lessonID)
    {
        $lesson = Lesson::with('course')->find($lessonID);

        if(!$lesson->is_free && !auth()->user()->subscriptions()->where('course_id', $lesson->course->id)->exists()){
            return [
                'data' => 'null',
                'message' => 'This lesson is not free. Please subscribe to the course to access it.',
                'status' => 403
            ];
        }

        if(!$lesson){
            return [
                'data' => null,
                'message' => 'Lesson not found',
                'status' => 404
            ];
        }
        return [
            'data' => new LessonResource($lesson),
            'message' => 'get course details successfully',
            'status' => 200
        ];
    }

    public function createLesson($request)
    {
        $data = $request->all();
        $teacher = auth()->user();
        $course = Course::find($request->course_id);

        if (!$course) {
            return [
                'data' => null,
                'message' => 'course not found',
                'status' => 404
            ];
        }

//        if ($course->teacher_id !== $teacher->id) {
//            return [
//                'data' => null,
//                'message' => 'You are not authorized to create lessons for this course.',
//                'status' => 403
//            ];
//        }

        $path = $request->file('image_url')->store('lessons/images', 'public');
        $data['image_url'] = 'public/storage/' . $path;

        $path = $request->file('video_url')->store('lessons/videos', 'public');
        $data['video_url'] = 'public/storage/' . $path;

        $fullVideoPath = storage_path('app/public/' . $path);

        $duration = $this->getVideoDurationWithFFprobe($fullVideoPath);
        $data['video_duration'] = $duration;

        $lesson = Lesson::create($data);

        return [
            'data' => new LessonResource($lesson->fresh()),
            'message' => ' Lesson created successfully',
            'status' => 201
        ];
    }

    public function updateLesson($request, $lesson)
    {
        if (!$request->hasAny(['title', 'description', 'image_url'])) {
            return [
                'data' => null,
                'message' => 'No data provided for update.',
                'status' => 400
            ];
        }

        $lesson->update([
            'title' => $request->title ?? $lesson->title,
            'description' => $request->description ?? $lesson->description,
            'image_url' => $request->image_url ?? $lesson->image_url,
        ]);

        if ($request->hasFile('image_url')) {
            $imagePath = $request->file('image_url')->store('lessons/images', 'public');
            $lesson->update([
                'image_url' => 'public/storage/' . $imagePath,
            ]);
        }

        return [
            'data' => new LessonResource($lesson->fresh()),
            'message' => 'Lesson updated successfully',
            'status' => 200
        ];
    }

    private function getVideoDurationWithFFprobe($filePath): float
    {
        $command = "ffprobe -v error -show_entries format=duration " .
            "-of default=noprint_wrappers=1:nokey=1 " .
            escapeshellarg($filePath);

        $output = shell_exec($command);

        return $output ? floatval(trim($output)) : 0;
    }


}
