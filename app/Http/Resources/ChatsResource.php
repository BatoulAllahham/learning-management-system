<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sender_id' => $this->sender_id,
            'receiver_id' => $this->receiver_id,
            'receiver_name' => $this->whenLoaded('receiver', function () {
                return $this->receiver->username;
            }),
            'receiver_avatar' => $this->whenLoaded('receiver', function () {
                return $this->receiver->profile->avatar_url ?? null;
            }),
            'last_message' => new MessageResource($this->whenLoaded('messages', function () {
                return $this->messages->last();
            })),
            'messages' => MessageResource::collection($this->whenLoaded('messages')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
