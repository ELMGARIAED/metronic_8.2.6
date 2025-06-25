<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\AddExtraSubCategoryRequest;
use App\Http\Requests\Admin\UpdateExtraSubCategoryRequest;
use App\Models\ExtraSubCategory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

class ExtraSubCategoriesController extends BaseAdminController
{
    protected string $modelClass = ExtraSubCategory::class;
    protected string $viewPath = 'admin.pages.categories.extra_sub_categories';
    protected array $formFields = ['en_name', 'ar_name', 'sub_category_id', 'status', 'image'];
    protected bool $useLogs = true;
    protected array $displayNameFields = ['name'];
    protected ?string $storeRequestClass = AddExtraSubCategoryRequest::class;
    protected ?string $updateRequestClass = UpdateExtraSubCategoryRequest::class;

    /**
     * Override index to pass category_id and sub_category_id to view.
     */
    public function index(): Factory|View|Application
    {
        $category_id = request()->route('category_id');
        $sub_category_id = request()->route('sub_category_id');

        return view("{$this->viewPath}.index", compact('category_id', 'sub_category_id'));
    }

    /**
     * Override create to pass category_id and sub_category_id to view.
     */
    public function create(): Factory|View|Application
    {
        $category_id = request()->route('category_id');
        $sub_category_id = request()->route('sub_category_id');
        return view("{$this->viewPath}.add", compact('category_id', 'sub_category_id'));
    }

    /**
     * Override edit to pass category_id and sub_category_id to view.
     */
    public function edit($id): Factory|View|Application
    {
        $data = $this->modelClass::findOrFail($id);
        $category_id = request()->route('category_id');
        $sub_category_id = request()->route('sub_category_id');
        return view("{$this->viewPath}.edit", compact('data', 'category_id', 'sub_category_id'));
    }

    /**
     * Override store to merge sub_category_id from route and handle image upload.
     */
    public function store(Request $request): array
    {
        $sub_category_id = $request->route('sub_category_id');
        $request->merge(['sub_category_id' => $sub_category_id]);
        return parent::store($request);
    }

    /**
     * Override update to merge sub_category_id from route and handle image upload.
     */
    public function update(Request $request): array
    {
        $sub_category_id = $request->route('sub_category_id');
        $request->merge(['sub_category_id' => $sub_category_id]);
        return parent::update($request);
    }

    /**
     * Filter query based on request parameters and route params.
     */
    protected function getFilters(Request $request, $query): void
    {
        $sub_category_id = $request->route('sub_category_id');
        $query->where('sub_category_id', $sub_category_id);

        if ($id = $request->get('id')) {
            $query->where('id', $id);
        }

        if ($name = $request->get('name')) {
            $query->where(function ($q) use ($name) {
                $q->where('en_name', 'like', "%{$name}%")
                    ->orWhere('ar_name', 'like', "%{$name}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
    }

    /**
     * Additional columns to add to DataTables.
     */
    protected function getExtraColumns(): array
    {
        return [
            'name' => fn($item) => $item->name,
            'sub_category_name' => fn($item) => optional($item->sub_category)->name,
            'created_at' => fn($item) => $item->created_at ? $item->created_at->toDateString() : '',
        ];
    }

    /**
     * Handle image upload for fileUploads array.
     */
    protected array $fileUploads = [
        'image' => 'extra_sub_categories/images',
    ];
}
