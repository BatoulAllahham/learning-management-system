<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteConversationRequest;
use App\Http\Requests\GetAllChatsRequest;
use App\Http\Requests\GetChatByIdRequest;
use App\Http\Resources\ChatsResource;
use App\Http\Resources\ConversationResource;
use App\Models\Conversation;
use App\Responses\ApiResponse;
use Illuminate\Support\Facades\Auth;

class ConversationController extends Controller
{
    use ApiResponse;
    public function index(GetAllChatsRequest $getAllChatsRequest)
    {
        $userId = Auth::id();
        $conversations = Conversation::query()->where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->with(['sender', 'receiver'])
            ->get();
        return $this->apiResponse(
            ChatsResource::collection($conversations),
            'retrieved successfully',
            200);
    }

    public function getChatById(GetChatByIdRequest $getChatByIdRequest)
    {
        $conversationId = $getChatByIdRequest->validated('conversation_id');
        $conversation = Conversation::query()
            ->with('messages')
            ->find($conversationId);
        if (!$conversation) {
            return $this->apiResponse(null, 'Conversation not found.', 404);
        }
        $currentUserId = auth()->id();
        if ($conversation->sender_id !== $currentUserId && $conversation->receiver_id !== $currentUserId) {
            return $this->apiResponse(null, 'Unauthorized access to this conversation.', 403);
        }
        $conversation->messages()
            ->where('sender_id', $currentUserId)
            ->where('status', 'unread')
            ->update(['status' => 'read']);
        $conversation->load('messages');

        return $this->apiResponse(
            new ConversationResource($conversation),
            'Conversation retrieved successfully.',
            200
        );
    }



    public function destroy(DeleteConversationRequest $deleteConversationRequest)
    {
        $conversationId = $deleteConversationRequest->validated('conversation_id');
        $conversation = Conversation::query()->find($conversationId);
        if (!$conversation) {
            return $this->apiResponse(null, 'Conversation not found.', 404);
        }
        $conversation->delete();
        return $this->apiResponse(null, 'Conversation deleted successfully.', 200);
    }


}
