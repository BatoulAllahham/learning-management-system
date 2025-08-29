<?php

namespace App\Services;
use App\Http\Resources\NotificationResource;
use App\Models\Course;
use App\Models\Notification as NotificationModel;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Exception\FirebaseException;
use Kreait\Firebase\Exception\MessagingException;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
class NotificationService
{

    public function getNotifications()
    {
        $notifications = auth()->user()->notifications;

        if($notifications->isEmpty()) {
            return [
                'data' => null,
                'message' => 'Nothing to show.',
                'status' => 200
            ];
        }

        return [
            'data' => NotificationResource::collection($notifications),
            'message' => 'Get notifications successfully',
            'status' => 200
        ];
    }


    public function send($user, $type,$title, $message,$object_id)
    {
        $serviceAccountPath = storage_path('app/firebase/pro005-new-firebase-adminsdk-fbsvc-4c8249eedc.json');

        $factory = (new Factory)->withServiceAccount($serviceAccountPath);

        $messaging = $factory->createMessaging();

        $notification = [
            'title' => $title,
            'body' => $message,
            'sound' => 'default',
        ];

        $data = [
            'title' => $title,
            'message' => $message,
            'notification_count' => $user->unreadNotifications->count(),
        ];

        if($user->fcm_token){
            $cloudMessage = CloudMessage::withTarget('token', $user['fcm_token'])
                ->withNotification($notification)
                ->withData($data);
        }

        try {
            if($type != 'new_message')
            {
                NotificationModel::query()->create([
                    'type' => $type,
                    'notifiable_type' => 'App\Models\User',
                    'notifiable_id' => $user['id'],
                    'data' => json_encode([
                        'user' => $user['username'],
                        'title' => $title,
                        'message' => $message,
                        'object_id' => $object_id,
                    ]),
                ]);
            }


            if($user->fcm_token){
                $messaging->send($cloudMessage);
            }

            return true;
        } catch (MessagingException $e) {
            Log::error($e->getMessage());
            return false;
        } catch (FirebaseException $e) {
            Log::error($e->getMessage());
            return false;
        }
    }

    public function readNotification($notificationId)
    {
        $courseService = app(\App\Services\CourseService::class);
        $lessonService = app(\App\Services\LessonService::class);
        $postService = app(\App\Services\PostService::class);
        $profileService = app(\App\Services\ProfileService::class);
        $notification = auth()->user()->notifications()->find($notificationId);

        if (!$notification) {
            return [
                'data' => null,
                'message' => 'notification not found',
                'status' => 404
            ];
        }

        $notification->markAsRead();

        if($notification->type == 'new_course'){
            return $courseService->getCourseDetails($notification->data['object_id']);
        }
        elseif ($notification->type == 'new_lesson'){
            return $lessonService->getLessonDetails($notification->data['object_id']);
        }
        elseif ($notification->type == 'new_post'){
            return $postService->post($notification->data['object_id']);
        }
        elseif ($notification->type == 'new_follower'){
            return $profileService->profile($notification->data['object_id']);
        }
        elseif ($notification->type == 'new_subscriber'){
            return $courseService->getCourseDetails($notification->data['object_id']);
        }
        // $notification->type == 'course_review'  new_follower
        else{
            return $courseService->getCourseDetails($notification->data['object_id']);
        }
    }

    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return [
            'data' => null,
            'message' => 'All notifications marked as read successfully.',
            'status' => 200
        ];
    }

    public function destroy($notificationId)
    {
        $notification = auth()->user()->notifications()->find($notificationId);

        if(!$notification){
            return [
                'data' => null,
                'message' => 'notification not found',
                'status' => 404
            ];
        }

        $notification->delete();

        return [
            'data' => null,
            'message' => 'notification deleted successfully',
            'status' => 200
        ];
    }
}
