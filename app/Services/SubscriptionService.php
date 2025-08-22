<?php

namespace App\Services;

use App\Http\Resources\CourseResource;
use App\Http\Resources\PaymentsResource;
use App\Jobs\NotificationJob;
use App\Models\Commission;
use App\Models\CompletedCourse;
use App\Models\Course;
use App\Models\User;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Stripe\Webhook;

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

        if($course->is_free){
            auth()->user()->subscribedCourses()->attach($course_id, [
                'amount' => 0,
                'teacher_earning' => 0,
                'platform_earning' => 0,
                'subscribed_at' => now(),
            ]);
        }

        else if($request->method_payment == 'points' && !$course->is_free){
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

            Stripe::setApiKey(env('STRIPE_SECRET'));

            $paymentIntent = PaymentIntent::create([
                'amount' => $course->price * 100,
                'currency' => 'usd',
                'metadata' => [
                    'user_id' => auth()->user()->id,
                    'course_id' => $course_id,
                    'amount' => $course->price
                ],
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
            ]);

            return [
                'data' => ['clientSecret' => $paymentIntent->client_secret],
                'message' => 'Payment gateway has ben created successfully',
                'status' => 201
            ];
        }

        NotificationJob::dispatch(
            collect([$course->teacher]),
            'new_subscriber',
            'NEXORA Academy–New subscriber',
            " New subscriber to ".$course->title." course",
            $course->id
        );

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


    public function handleWebhook($request)
    {
        $payload = @file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
        $endpoint_secret = env('STRIPE_WEBHOOK_SECRET');

        try {
            $event = Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
        } catch (\Exception $e) {
            return false;
        }

        if ($event->type === 'payment_intent.succeeded') {
            $paymentIntent = $event->data->object;

            $userId = $paymentIntent->metadata->user_id;
            $courseId = $paymentIntent->metadata->course_id;

            $user = User::query()->where('id',$userId)->first();


            $amount = $paymentIntent->metadata->amount;
            $teacherEarning = 0;
            $platformEarning = 0;

            if ($amount > 0) {
                $commission = Commission::latest()->first();
                $teacherEarning = $amount * ($commission->teacher_percentage / 100);
                $platformEarning = $amount * ($commission->platform_percentage / 100);
            }

             $user->subscribedCourses()->attach($courseId, [
                'amount' => $amount,
                'teacher_earning' => $teacherEarning,
                'platform_earning' => $platformEarning,
                'subscribed_at' => now(),
            ]);

            $course = Course::query()->where('id',$courseId)->first();

            NotificationJob::dispatch(
                collect([$course->teacher]),
                'new_subscriber',
                'NEXORA Academy–New subscriber',
                " New subscriber to ".$course->title." course",
                $course->id
            );
        }

        return true;
    }



}



