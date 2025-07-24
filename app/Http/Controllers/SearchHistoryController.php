<?php

namespace App\Http\Controllers;

use App\Responses\ApiResponse;
use App\Services\SearchService;
use Illuminate\Http\Request;
use Throwable;

class SearchHistoryController extends Controller
{
    use ApiResponse;

    private $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    public function getSearchHistory(Request $request)
    {
        $data =[];
        try {
            $data = $this->searchService->getSearchHistory();
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function destroy($searchHistoryId)
    {
        $data =[];
        try {
            $data = $this->searchService->destroy($searchHistoryId);
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

}
