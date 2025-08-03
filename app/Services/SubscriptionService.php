<?php

namespace App\Services;

use App\Http\Resources\CourseResource;
use App\Http\Resources\PaymentsResource;
use App\Models\Commission;
use App\Models\CompletedCourse;
use App\Models\Course;

class SubscriptionService
{
    public function subscribeCourse($request)
    {
        $course_id = $request->course_id;

        $course = Course::find($course_id);

        if(!$course || $course->approval_status != 'approved') {
            return [
                'data' => null,
                'message' => 'course not found',
                'status' => 404
            ];
        }

        if(auth()->user()->subscribedCourses()->where('course_id', $course_id)->exists()) {
            return [
                'data' => null,
                'message' => 'Already subscribed',
                'status' => 409
            ];
        }

        if($request->method_payment == 'points' && !$course->is_free){
            $courses_id = auth()->user()->subscriptions()
                ->where('platform_earning', '<', 0)->pluck('course_id')->toArray();

            $previous_point_payments = Course::whereIn('id',$courses_id)->sum('price') * 2;
            $total_points = auth()->user()->viewLesson()->count() * 20;
            $current_points = $total_points - $previous_point_payments;

            if($current_points < $course->price) {
                return [
                    'data' => [
                        'current_points' => $current_points . ' point',
                        'price_of_course' => $course->price * 2 .' point',
                    ],
                    'message' => 'You do not have enough points to subscribe this course',
                    'status' => 402
                ];
            }

            auth()->user()->subscribedCourses()->attach($course_id, [
                'amount' => 0,
                'teacher_earning' => $course->price * (30 / 100),
                'platform_earning' => $course->price * (30 / 100) * -1,
                'subscribed_at' => now(),
            ]);

        }
        else {
            $amount = $course->price;
            $teacherEarning = 0;
            $platformEarning = 0;

            if ($amount > 0) {
                $commission = Commission::latest()->first();
                $teacherEarning = $amount * ($commission->teacher_percentage / 100);
                $platformEarning = $amount * ($commission->platform_percentage / 100);
            }

            auth()->user()->subscribedCourses()->attach($course_id, [
                'amount' => $amount,
                'teacher_earning' => $teacherEarning,
                'platform_earning' => $platformEarning,
                'subscribed_at' => now(),
            ]);
        }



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
        $completedCoursesID = auth()->user()->completedCourses()->pluck('course_id');

        $courses = auth()->user()->subscribedCourses()
            ->whereNotIn('course_id',$completedCoursesID)->latest()->get();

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



