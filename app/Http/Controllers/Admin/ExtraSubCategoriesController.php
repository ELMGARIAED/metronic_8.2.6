<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddExtraSubCategoryRequest;
use App\Http\Requests\Admin\AddSubCategoryRequest;
use App\Http\Requests\Admin\UpdateExtraSubCategoryRequest;
use App\Http\Requests\Admin\UpdateSubCategoryRequest;
use App\Models\ExtraSubCategory;
use App\Models\SubCategory;
use Carbon\Carbon;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Yajra\DataTables\DataTables;
use Yajra\DataTables\Exceptions\Exception;

class ExtraSubCategoriesController extends Controller
{
    /**
     * Show the index page.
     * @param $category_id
     * @param $sub_category_id
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function index($category_id, $sub_category_id)
    {
        return view('admin.pages.categories.extra_sub_categories.index', ['category_id' => $category_id, 'sub_category_id' => $sub_category_id]);
    }

    /**
     * load extra sub categories in index page
     * @param Request $request
     * @param $category_id
     * @param $sub_category_id
     * @return JsonResponse
     * @throws Exception
     */
    public function load(Request $request, $category_id, $sub_category_id)
    {
        $extra_sub_categories = ExtraSubCategory::query()->where('sub_category_id', $sub_category_id);
        $id = $request->get('id', false);
        if ($id) {
            $extra_sub_categories->where('id', $id);
        }
        $name = $request->get('name', false);
        if ($name) {
            $extra_sub_categories->where(function ($query) use ($name) {
                $query->where('en_name', 'like', '%' . $name . '%')
                    ->orWhere('ar_name', 'like', '%' . $name . '%');
            });
        }
        $status = $request->get('status', false);
        if ($status) {
            $extra_sub_categories->where('status', $status);
        }
        return DataTables::make($extra_sub_categories)
            ->escapeColumns([])
            ->addColumn('created_at', function ($extra_sub_category) {
                return Carbon::parse($extra_sub_category->created_at)->toDateString();
            })
            ->addColumn('name', function ($extra_sub_category) {
                return $extra_sub_category->name;
            })
            ->addColumn('sub_category_name', function ($extra_sub_category) {
                return $extra_sub_category->sub_category->name;
            })
            ->addColumn('actions', function ($extra_sub_category) {
                return null;
            })
            ->make();
    }

    /**
     * Show the create page.
     * @param $category_id
     * @param $sub_category_id
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function create($category_id, $sub_category_id)
    {
        return view('admin.pages.categories.extra_sub_categories.add', ['category_id' => $category_id, 'sub_category_id' => $sub_category_id]);
    }

    /**
     * Store extra sub_category function
     * @param AddExtraSubCategoryRequest $request
     * @param $category_id
     * @param $sub_category_id
     * @return array
     */
    public function store(AddExtraSubCategoryRequest $request, $category_id, $sub_category_id)
    {
        $data = $request->only([
            'en_name', 'ar_name'
        ]);
        $data['sub_category_id'] = $sub_category_id;
        $data['status'] = $request['status'] == "on" ? 'active' : 'inactive';
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $data['image'] = uploadFileImage($image, 'extra_sub_categories/images');
        }
        $item = ExtraSubCategory::query()->create($data);
        if ($item) {
            $return = ["result" => "ok", "message" => admin("Add Operation Successfully")];
        } else {
            $return = ["result" => "error", "message" => admin("Add Operation Failed")];
        }
        return $return;
    }

    /**
     * Show the edit page.
     * @param $category_id
     * @param $sub_category_id
     * @param $id
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function edit($category_id, $sub_category_id, $id)
    {
        $data = ExtraSubCategory::query()->findOrFail($id);
        return view('admin.pages.categories.extra_sub_categories.edit', ['data' => $data, 'category_id' => $category_id, 'sub_category_id' => $sub_category_id]);
    }

    /**
     * Update extra sub_category Function
     * @param UpdateExtraSubCategoryRequest $request
     * @param $category_id
     * @param $sub_category_id
     * @return array
     */
    public function update(UpdateExtraSubCategoryRequest $request, $category_id, $sub_category_id)
    {
        $data = $request->only([
            'en_name', 'ar_name'
        ]);
        $data['sub_category_id'] = $sub_category_id;
        $data['status'] = $request['status'] == "on" ? 'active' : 'inactive';
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $data['image'] = uploadFileImage($image, 'extra_sub_categories/images');
        }
        ExtraSubCategory::query()->findOrFail($request->get('id'))->update($data);
        $item = ExtraSubCategory::query()->findOrFail($request->get('id'));
        if ($item) {
            $return = ["result" => "ok", "message" => admin("Edit Operation Successfully")];
        } else {
            $return = ["result" => "error", "message" => admin("Edit Operation Failed")];
        }
        return $return;

    }

    /**
     * Delete Item
     * @param Request $request
     * @param $category_id
     * @param $sub_category_id
     * @return ResponseFactory|Application|Response
     */
    public function destroy(Request $request, $category_id, $sub_category_id)
    {
        $data = ExtraSubCategory::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        if ($data->delete()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

    /**
     * Disable Item
     * @param Request $request
     * @param $category_id
     * @param $sub_category_id
     * @return ResponseFactory|Application|Response
     */
    public function disable(Request $request, $category_id, $sub_category_id)
    {
        $data = ExtraSubCategory::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        $data->status = 'inactive';
        if ($data->save()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

    /**
     * Activate Item
     * @param Request $request
     * @param $category_id
     * @param $sub_category_id
     * @return ResponseFactory|Application|Response
     */
    public function activate(Request $request, $category_id, $sub_category_id)
    {
        $data = ExtraSubCategory::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        $data->status = 'active';
        if ($data->save()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

}
