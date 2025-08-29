<?php

namespace App\Services;

use App\Http\Resources\LessonResource;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;

class LessonService
{
    private $notificationService;

    public function __construct(NotificationService $notificationService) {
        $this->notificationService = $notificationService;
    }
    public function getCourseLesson($courseID)
    {
        $course = Course::find($courseID);

        if (!$course ||(auth()->user()->role =='student' && $course->approval_status != 'approved')) {
            return [
                'data' => null,
                'message' => 'course not found',
                'status' => 404
            ];
        }



        $lessons = $course->lessons()->orderByDesc('is_free') ;

        if (auth()->user()->role != 'teacher') {
            $subscription = $course->subscriptions()->where('student_id', auth()->user()->id)->first();
            if($subscription){
                $lessons->where(function($q) use ($subscription) {
                    $q->whereNull('deleted_at')
                    ->orWhere('deleted_at', '>', $subscription->subscribed_at);
                });
            }
        }else {

            $lessons->whereNull('deleted_at');
        }

        $result = $lessons->get();

        if($result->isEmpty())
            return [
                'data' =>null,
                'message' => 'This course currently has no lessons.',
                'status' =>200
            ];

        return [
            'data' => LessonResource::collection($result),
            'message' => 'Get lessons successfully',
            'status' => 200
            ];
    }

    public function getLessonDetails($lessonID)
    {
        $lesson = Lesson::with('course')->find($lessonID);

        if(!$lesson){
            return [
                'data' => null,
                'message' => 'Lesson not found',
                'status' => 404
            ];
        }

        $course = Course::where('id', $lesson->course_id)->first();

        if(auth()->user()->role =='student' && $course->approval_status != 'approved'){
            return [
                'data' => null,
                'message' => 'Lesson not found',
                'status' => 404
            ];
        }


        if(
            !$lesson->is_free &&
            !auth()->user()->subscriptions()->where('course_id', $lesson->course->id)->exists() &&
            !auth()->user()->courses()->where('id', $lesson->course->id)->exists()&&
            !auth()->user()->role =='admin'
        ){
            return [
                'data' => 'null',
                'message' => 'This lesson is not free. Please subscribe to the course to access it.',
                'status' => 403
            ];
        }

        return [
            'data' => new LessonResource($lesson),
            'message' => 'get lesson details successfully',
            'status' => 200
        ];
    }

    public function createLesson($request)
    {
        $teacher = auth()->user();

        $course = Course::find($request->course_id);

        if ($course->teacher_id !== $teacher->id) {
            return [
                'data' => null,
                'message' => 'You are not authorized to create lessons for this course.',
                'status' => 403
            ];
        }

        if (!$course) {
            return [
                'data' => null,
                'message' => 'course not found',
                'status' => 404
            ];
        }

        $lesson = Lesson::create($request->all());

        $students = $course->students()->get();

        foreach ($students as $student) {
               $notification =  $this->notificationService->send(
                $student,
                'new_lesson',
                'NEXORA Academy–New Lesson',
                "A new lesson has added to the \"$course->title\" course.",
                $lesson->id
            );
        }

        return [
            'data' => new LessonResource($lesson),
            'message' => ' Lesson created successfully',
            'status' => 201
        ];
    }

    public function updateLesson($request, $lesson)
    {
        $teacher = auth()->user();
        $course = Course::where('id', $lesson->course_id)->first();

        if ($course->teacher_id !== $teacher->id) {
            return [
                'data' => null,
                'message' => 'You are not authorized to update lessons for this course.',
                'status' => 403
            ];
        }

        if (!$request->hasAny(['title', 'description', 'image_url','video_url','video_duration','is_free'])) {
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
            'video_url' => $request->video_url ?? $lesson->video_url,
            'video_duration' => $request->video_duration ?? $lesson->video_duration,
            'is_free' => $request->is_free ?? $lesson->is_free,
        ]);


        return [
            'data' => new LessonResource($lesson->fresh()),
            'message' => 'Lesson updated successfully',
            'status' => 200
        ];
    }


    public function destroy($lessonId)
    {
        $lesson = Lesson::query()->find($lessonId);

        if (!$lesson) {
            return [
                'data' => null,
                'message' => 'Lesson not found',
                'status' => 404
            ];
        }
        Lesson::query()->where('id', $lessonId)->update(['deleted_at'=>now()]);

        return [
            'data' => null,
            'message' => 'Lesson deleted successfully',
            'status' => 200
        ];
    }

}



