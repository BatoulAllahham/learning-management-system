<?php

namespace App\Http\Controllers;

use App\Http\Requests\RemoveSingleCategoryRequest;
use App\Http\Requests\UserCategoriesRequest;
use App\Http\Resources\CategoryResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;


class UserCategoryController extends Controller
{
    public function getMyCategories() : JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $user->load('categories');
        return response()->json([
            'categories'=>CategoryResource::collection($user->categories),
        ]);

    }

    public function storeUserCategories(UserCategoriesRequest $userCategoriesRequest) : JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $categoryIds = $userCategoriesRequest->validated('category_ids');
        $user->categories()->sync($categoryIds);
        $user->load('categories');
        return response()->json([
            'message' => 'Categories stored successfully.',
            'categories' => CategoryResource::collection($user->categories),
        ], 201);

    }


    public function deleteCategory(RemoveSingleCategoryRequest $removeSingleCategoryRequest) : JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $categoryId = $removeSingleCategoryRequest->validated('category_id');
        $detachedCount = $user->categories()->detach($categoryId);
        $user->load('categories');

        if ($detachedCount === 0) {
            return response()->json([
                'message' => 'Category was not found in your list, or already removed.',
                'categories' => CategoryResource::collection($user->categories),
            ], 200);
        }
        return response()->json([
            'message' => 'Category removed from your list successfully.',
        ], 200);

    }


}
