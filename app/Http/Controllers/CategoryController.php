<?php

namespace App\Http\Controllers;

use App\Responses\ApiResponse;
use App\Services\CategoryService;
use Throwable;


class CategoryController extends Controller
{
    use ApiResponse;
    private $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService ;
    }

    public function getCategories()
    {
        $data =[];
        try {
            $data = $this->categoryService->getCategories();
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

}
