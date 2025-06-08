<?php

namespace App\Http\Controllers;

use App\Http\Resources\CommissionResource;
use App\Models\Commission;
use App\Responses\ApiResponse;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    use ApiResponse;
    public function updateCommission(Request $request)
    {
        $request->validate([
            'platform_percentage' => 'required|numeric|min:0|max:100',
        ]);

        $platform = $request->platform_percentage;
        $teacher = 100 - $platform;

        $commission = Commission::create([
            'teacher_percentage' => $teacher,
            'platform_percentage' => $platform,
        ]);
        return $this->apiResponse(
            new CommissionResource ($commission),
            'Get commissions  successfully',
            201
        );
    }

    public function getCommission()
    {
        $commissions = Commission::orderBy('created_at', 'desc')->get();

        return $this->apiResponse(
             CommissionResource::collection($commissions),
            'Get commissions  successfully',
            200
        );
    }
}
