<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Responses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FcmTokenController extends Controller
{
    use ApiResponse;

    public function updateToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        /** @var User $user */
        $user = Auth::user();

        $user->fcm_token = $request->fcm_token;
        $user->save();

        return $this->apiResponse(
            [
                'message' => 'FCM token updated successfully.',
            ]
        );
    }
}
