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
     * Return all active categories.
     */
    public function categories(): JsonResponse
    {
        $categories = Category::query()->where('status', 'active')->get();
        return $this->sendResponseApi(CategoryResource::collection($categories), api('Data Returned Successfully'));
    }

    /**
     * Return all active sub-categories for a given category.
     */
    public function sub_categories(int $category_id): JsonResponse
    {
        $subCategories = SubCategory::query()->where([
            ['category_id', '=', $category_id],
            ['status', '=', 'active']
        ])->get();
        return $this->sendResponseApi(SubCategoryResource::collection($subCategories), api('Data Returned Successfully'));
    }

    /**
     * Return all active extra sub-categories for a given sub-category.
     */
    public function extra_sub_categories(int $sub_category_id): JsonResponse
    {
        $extraSubCategories = ExtraSubCategory::query()->where([
            ['sub_category_id', '=', $sub_category_id],
            ['status', '=', 'active']
        ])->get();
        return $this->sendResponseApi(ExtraSubCategoryResource::collection($extraSubCategories), api('Data Returned Successfully'));
    }
}
