<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\CategoryResource;
use App\Http\Resources\API\V1\ExtraSubCategoryResource;
use App\Http\Resources\API\V1\SubCategoryResource;
use App\Models\Category;
use App\Models\ExtraSubCategory;
use App\Models\SubCategory;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    /**
     * categories function
     * @return JsonResponse
     */
    public function categories(): JsonResponse
    {
        $data = Category::query()->where('status', 'active')->get();
        return $this->sendResponseApi(CategoryResource::collection($data), api('Data Returned Successfully'));
    }

    /**
     * sub_categories function
     * @param $category_id
     * @return JsonResponse
     */
    public function sub_categories($category_id): JsonResponse
    {
        $data = SubCategory::query()->where('category_id', $category_id)->where('status', 'active')->get();
        return $this->sendResponseApi(SubCategoryResource::collection($data), api('Data Returned Successfully'));
    }

    /**
     * extra_sub_categories function
     * @param $sub_category_id
     * @return JsonResponse
     */
    public function extra_sub_categories($sub_category_id): JsonResponse
    {
        $data = ExtraSubCategory::query()->where('sub_category_id', $sub_category_id)->where('status', 'active')->get();
        return $this->sendResponseApi(ExtraSubCategoryResource::collection($data), api('Data Returned Successfully'));
    }
}
