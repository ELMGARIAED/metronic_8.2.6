<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\AddCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;

class CategoriesController extends BaseAdminController
{
    protected string $modelClass = Category::class;
    protected string $viewPath = 'admin.pages.categories';

    // Fields that will be accepted for create/update
    protected array $formFields = ['en_name', 'ar_name'];

    // Configure file uploads: field => path
    protected array $fileUploads = [
        'image' => 'categories/images',
    ];

    // Fields to use for display name in logs (priority order)
    protected array $displayNameFields = ['name'];

    // Enable logging
    protected bool $useLogs = true;

    // Set the FormRequest classes for validation on store and update
    protected ?string $storeRequestClass = AddCategoryRequest::class;
    protected ?string $updateRequestClass = UpdateCategoryRequest::class;

    /**
     * Override getFilters method to add custom filtering for categories
     */
    protected function getFilters($request, $query): void
    {
        $id = $request->get('id');
        if ($id) {
            $query->where('id', $id);
        }

        $name = $request->get('name');
        if ($name) {
            $query->where(function ($q) use ($name) {
                $q->where('en_name', 'like', "%{$name}%")
                    ->orWhere('ar_name', 'like', "%{$name}%");
            });
        }

        $status = $request->get('status');
        if ($status) {
            $query->where('status', $status);
        }
    }

    /**
     * Add extra columns to datatable, e.g. created_at and name
     */
    protected function getExtraColumns(): array
    {
        return [
            'created_at' => function ($category) {
                return \Carbon\Carbon::parse($category->created_at)->toDateString();
            },
            'name' => function ($category) {
                return $category->name;
            },
            'actions' => function ($category) {
                return null; // Customize if needed
            },
        ];
    }

    /**
     * Optional: you can override afterStore or afterUpdate hooks if needed
     */
    protected function afterStore($request, $item): void
    {
        $item->refresh();
    }

    protected function afterUpdate($request, $item): void
    {
        $item->refresh();
    }
}
