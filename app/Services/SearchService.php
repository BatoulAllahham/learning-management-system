<?php

namespace App\Services;

use App\Http\Resources\SearchHistoryResource;

class SearchService
{
    public function getSearchHistory()
    {
        $seachHistory = auth()->user()->searchHistory()->get();

        if($seachHistory->isEmpty()){
            return [
                'data' => null,
                'message' => 'no thing to show',
                'status' => 200
            ];
        }

        return [
          'data' => SearchHistoryResource::collection($seachHistory),
          'message' => 'Get search history successfully',
          'status' => 200
        ];
    }

    public function destroy($searchHistoryId)
    {
        $serchHistory = auth()->user()->searchHistory()->find($searchHistoryId)->first();

        if(!$serchHistory) {
            return [
                'data' => null,
                'message' => 'Not found',
                'status' => 404
            ];
        }

            $serchHistory->delete();

            return [
                'data' => null,
                'message' => 'search key deleted successfully',
                'status' => 200
            ];

    }
}
