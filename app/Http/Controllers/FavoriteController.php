<?php

namespace App\Http\Controllers;

use App\Responses\ApiResponse;
use App\Services\FavoriteService;
use Illuminate\Http\Request;
use Throwable;

class FavoriteController extends Controller
{
    use ApiResponse;

    private $favoriteService;

    public function __construct(FavoriteService $favoriteService){
        $this->favoriteService = $favoriteService;
    }
    public function manageFavorite($course_id)
    {
        $data =[];

        try {
            $data = $this->favoriteService->manageFavorite($course_id);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function getFavoriteCourses()
    {
        $data =[];

        try {
            $data = $this->favoriteService->getFavoriteCourses();
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }


}
