<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\AddSubCategoryRequest;
use App\Http\Requests\Admin\UpdateSubCategoryRequest;
use App\Models\SubCategory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

class SubCategoriesController extends BaseAdminController
{
    protected string $modelClass = SubCategory::class;
    protected string $viewPath = 'admin.pages.categories.sub_categories';
    protected array $formFields = ['en_name', 'ar_name', 'category_id', 'status', 'image'];
    protected bool $useLogs = true;
    protected array $displayNameFields = ['name'];
    protected ?string $storeRequestClass = AddSubCategoryRequest::class;
    protected ?string $updateRequestClass = UpdateSubCategoryRequest::class;

    protected array $fileUploads = [
        'image' => 'sub_categories/images',
    ];

    // Override index to pass category_id to view
    public function index(): Factory|View|Application
    {
        $category_id = request()->route('category_id');
        return view("{$this->viewPath}.index", compact('category_id'));
    }

    // Override create to pass category_id to view
    public function create(): Factory|View|Application
    {
        $category_id = request()->route('category_id');
        return view("{$this->viewPath}.add", compact('category_id'));
    }

    // Override edit to pass category_id to view
    public function edit($id): Factory|View|Application
    {
        $data = $this->modelClass::findOrFail($id);
        $category_id = request()->route('category_id');
        return view("{$this->viewPath}.edit", compact('data', 'category_id'));
    }

    // Merge category_id from route to request before store
    public function store(Request $request): array
    {
        $category_id = $request->route('category_id');
        $request->merge(['category_id' => $category_id]);
        return parent::store($request);
    }

    // Merge category_id from route to request before update
    public function update(Request $request): array
    {
        $category_id = $request->route('category_id');
        $request->merge(['category_id' => $category_id]);
        return parent::update($request);
    }

    // Add filters for DataTables query
    protected function getFilters(Request $request, $query): void
    {
        $category_id = $request->route('category_id');
        $query->where('category_id', $category_id);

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

    // Additional columns for DataTables
    protected function getExtraColumns(): array
    {
        return [
            'name' => fn($item) => $item->name,
            'category_name' => fn($item) => optional($item->category)->name,
            'created_at' => fn($item) => $item->created_at ? $item->created_at->toDateString() : '',
        ];
    }
}
