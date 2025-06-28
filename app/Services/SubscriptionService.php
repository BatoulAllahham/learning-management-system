<?php

namespace App\Services;

use App\Http\Resources\CourseResource;
use App\Http\Resources\PaymentsResource;
use App\Models\Commission;
use App\Models\Course;

class SubscriptionService
{
    public function subscribeCourse($courseId)
    {
        $course = Course::find($courseId);

        if(!$course || $course->approval_status != 'approved') {
            return [
                'data' => null,
                'message' => 'course not found',
                'status' => 404
            ];
        }

        if(auth()->user()->subscribedCourses()->where('course_id', $courseId)->exists()) {
            return [
                'data' => null,
                'message' => 'Already subscribed',
                'status' => 409
            ];
        }

        $amount = $course->price;
        $teacherEarning = 0;
        $platformEarning = 0;

        if ($amount > 0) {
            $commission = Commission::latest()->first();
            $teacherEarning = $amount * ($commission->teacher_percentage / 100);
            $platformEarning = $amount * ($commission->platform_percentage / 100);
        }

        auth()->user()->subscribedCourses()->attach($courseId, [
            'amount' => $amount,
            'teacher_earning' => $teacherEarning,
            'platform_earning' => $platformEarning,
            'subscribed_at' => now(),
        ]);

        return [
            'data' => null,
            'message' => 'Subscription successfully',
            'status' => 201
        ];
    }

    public function myPayments()
    {
        $my_payments = auth()->user()->subscriptions()
            ->with('course')->where('amount','>',0)
            ->latest()->get();

        if($my_payments->isEmpty()) {
            return [
                'data' => null,
                'message' => 'You have not any  payments yet',
                'status' => 200
            ];
        }
            return [
                'data' => PaymentsResource::collection($my_payments),
                'message' => 'Get payments successfully',
                'status' => 200
            ];
    }

    public function getOngoingCourses()
    {
        $courses = auth()->user()->subscribedCourses()->latest()->get();

        if($courses->isEmpty()) {
            return [
                'data' => null,
                'message' => 'You have not enrolled in any ongoing courses yet.',
                'status' => 200
            ];
        }

        return [
            'data' => CourseResource::collection($courses),
            'message' => 'Get ongoing courses successfully.',
            'status' => 200
        ];
    }
}
