<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteMessageRequest;
use App\Http\Requests\UpdateMessageRequest;
use App\Http\Resources\MessageResource;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\MessageRequest;
use App\Responses\ApiResponse;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class MessageController extends Controller
{
    use ApiResponse;

    public function sendMessage(MessageRequest $sendMessageRequest)
    {
        /** @var User $sender */
        $sender = Auth::user();
        $receiverId = $sendMessageRequest->validated('receiver_id');
        /** @var User|null $receiver */
        $receiver = User::query()->find($receiverId);

        if (!$receiver) {
            return $this->apiResponse(null, 'Receiver not found.', 404);
        }
        $conversation = Conversation::where(function ($query) use ($sender, $receiverId) {
            $query->where('sender_id', $sender->id)->where('receiver_id', $receiverId);
        })->orWhere(function ($query) use ($sender, $receiverId) {
            $query->where('sender_id', $receiverId)->where('receiver_id', $sender->id);
        })->first();
        if (!$conversation) {
            $conversation = Conversation::create([
                'sender_id' => $sender->id,
                'receiver_id' => $receiverId,
            ]);
        }
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $sender->id,
            'content' => $sendMessageRequest->validated('content'),
            'status' => 'unread',
        ]);

        if ($receiver->fcm_token) {
            $this->sendFCMNotification(
                $receiver->fcm_token,
                'New Message from ' . $sender->username,
                $sendMessageRequest->validated('content'),
                $message
            );
        }

        return $this->apiResponse(
            $message,
            'Message sent successfully.',
            201
        );
    }

    protected function sendFCMNotification($fcmToken, $title, $body, Message $message)
    {
        $factory = (new Factory())->withServiceAccount(config('services.firebase.credentials'));
        $messaging = $factory->createMessaging();

        $data = [
            'type' => 'new_message',
            'sender_id' => (string)$message->sender_id,
            'message_id' => (string)$message->id,
        ];

        $notification = Notification::create($title, $body);
        $notificationMessage = CloudMessage::new()
            ->toToken($fcmToken)
            ->withNotification($notification)
            ->withData($data);
        $messaging->send($notificationMessage);

    }


    public function update(UpdateMessageRequest $updateMessageRequest)
    {
        $messageId = $updateMessageRequest->validated('message_id');
        $message = Message::query()->find($messageId);
        if (!$message) {
            return $this->apiResponse(null, 'Message not found.', 404);
        }
        $message->update(['content' => $updateMessageRequest->validated('content')]);

        return $this->apiResponse(
            $message,
            'Message updated successfully.',
            200
        );
    }

    public function destroy(DeleteMessageRequest $deleteMessageRequest)
    {
        $messageId = $deleteMessageRequest->validated('message_id');
        $message = Message::query()->find($messageId);
        if (!$message) {
            return $this->apiResponse(null, 'Message not found.', 404);
        }
        $message->delete();
        return $this->apiResponse(
            null,
            'Message deleted successfully.',
            200
        );
    }


}
