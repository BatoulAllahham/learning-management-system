<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = User::where('email',$this->email)->first();
        if ($request->is('api/login')){
            return [
                'username' => $this->username,
                'email' => $this->email,
                'notification_count' => $user->unreadNotifications->count()
            ];
        }
        return [
            'username' => $this->username,
            'email' => $this->email,
        ];
    }
}
