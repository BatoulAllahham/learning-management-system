<?php

namespace App\Http\Controllers;

use App\Enums\MessageStatus;
use App\Http\Requests\ContactingMessageRequest;
use App\Http\Requests\IndexContactMessagesRequest;
use App\Http\Requests\ShowContactMessageRequest;
use App\Http\Resources\ContactingMessageDetailsResource;
use App\Http\Resources\ContactUsMessageResource;
use App\Models\ContactUsMessage;
use App\Models\User;
use App\Responses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactingController extends Controller
{
    use ApiResponse;

    public function sendContactMessage(ContactingMessageRequest $contactingMessageRequest)
    {
        /** @var User $sender */
        $sender = Auth::user();
        $validatedData = $contactingMessageRequest->validated();
        $validatedData['user_id'] = $sender->id;
        $validatedData['status'] = 'unread';
        $message = ContactUsMessage::create($validatedData);
        return $this->apiResponse(
            $message,
            'Contact message sent successfully.',
            201
        );
    }

    public function index(IndexContactMessagesRequest $indexContactMessagesRequest)
    {

        $perPage = $indexContactMessagesRequest->validated('per_page', 15);
        $statusFilter = $indexContactMessagesRequest->validated('status');
        $messageTypeFilter = $indexContactMessagesRequest->validated('message_type');
        $userIdFilter = $indexContactMessagesRequest->validated('user_id');

        $messages = ContactUsMessage::query()
            ->with('user')
            ->when($statusFilter, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($messageTypeFilter, function ($query, $type) {
                $query->where('message_type', $type);
            })
            ->when($userIdFilter, function ($query, $userId) {
                $query->where('user_id', $userId);
            })
            ->latest()
            ->paginate($perPage);

        return $this->apiResponse(
            ContactUsMessageResource::collection($messages),
            'Contact messages retrieved successfully.',
            200
        );

    }

    public function getContactingMessage (ShowContactMessageRequest $showContactMessageRequest)
    {
        $messageId = $showContactMessageRequest->validated('message_id');
        /** @var ContactUsMessage|null $message */
        $message = ContactUsMessage::query()->find($messageId);
        if (!$message) {
            return $this->apiResponse(null,'Contact message not found.', 404);
        }
        if ($message->status === MessageStatus::Unread) {
            $message->status = MessageStatus::Read;
            $message->save();
        }

        $message->load('user');

        return $this->apiResponse(
            new ContactingMessageDetailsResource($message),
            'Contact message details retrieved successfully.',
            200
        );
    }



}
