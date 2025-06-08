<?php

namespace App\Services;

use App\Http\Resources\CategoryResource;
use App\Models\Category;

class CategoryService
{
    public function getCategories()
    {
        $categories = Category::all();

        if($categories->isEmpty()){
            return [
                'data' => null,
                'message' => 'Categories not found.',
                'status' => 200
            ];
        }

        return [
            'data' => CategoryResource::collection($categories),
            'message' => 'get categories successfully',
            'status' => 200
        ];

    }
}
