<?php

namespace App\Http\Controllers;

use App\Jobs\NotificationJob;
use App\Notifications\NewMessageNotification;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests\DeleteMessageRequest;
use App\Http\Requests\UpdateMessageRequest;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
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

        if(!$receiver){
            return $this->apiResponse(
                null,
                'User not found.',
                400);
        }

        $conversation = Conversation::query()->where(
            fn($query) => $query->where('sender_id', $sender->id)->where('receiver_id', $receiverId)
        )->orWhere(
            fn($query) => $query->where('sender_id', $receiverId)->where('receiver_id', $sender->id)
        )->first();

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
//        if ($receiver && $receiver->fcm_token) {
//            $receiver->notify(new NewMessageNotification($sender, $message->content, $message->id));
//        }
        NotificationJob::dispatch(
            collect([$receiver]),
            'course_message',
            $sender->username,
            $message,
            $conversation->id
        );

        return $this->apiResponse(
            $message,
            'Message sent successfully.',
            200);
        }


    public function update(UpdateMessageRequest $updateMessageRequest)
    {
        $messageId = $updateMessageRequest->validated('message_id');
        $message = Message::query()->find($messageId);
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
        $message->delete();
        return $this->apiResponse(
            null,
            'Message deleted successfully.',
            200
        );
    }


}
