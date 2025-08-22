<?php

namespace App\Http\Controllers;

use App\Http\Resources\ResultResource;
use App\Responses\ApiResponse;
use Illuminate\Http\Request;
use Throwable;

class ResultController extends Controller
{
    use ApiResponse;

    public function result($quizId)
    {

        try {
            $reuslt = auth()->user()->results()->where('quiz_id',$quizId)->first();

            return $this->apiResponse(
                new ResultResource($reuslt),
                'Get quiz result successfully',
                200
            );
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }
}
