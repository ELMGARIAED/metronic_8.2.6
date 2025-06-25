<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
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

class CategoriesController extends Controller
{
    /**
     * Show the index page.
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function index()
    {
        return view('admin.pages.categories.index');
    }

    /**
     * load categories in index page
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function load(Request $request)
    {
        $categories = Category::query();
        $id = $request->get('id', false);
        if ($id) {
            $categories->where('id', $id);
        }
        $name = $request->get('name', false);
        if ($name) {
            $categories->where(function ($query) use ($name) {
                $query->where('en_name', 'like', '%' . $name . '%')
                    ->orWhere('ar_name', 'like', '%' . $name . '%');
            });
        }
        $status = $request->get('status', false);
        if ($status) {
            $categories->where('status', $status);
        }
        return DataTables::make($categories)
            ->escapeColumns([])
            ->addColumn('created_at', function ($category) {
                return Carbon::parse($category->created_at)->toDateString();
            })
            ->addColumn('name', function ($category) {
                return $category->name;
            })
            ->addColumn('actions', function ($category) {
                return null;
            })
            ->make();
    }

    /**
     * Show the create page.
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function create()
    {
        return view('admin.pages.categories.add');
    }

    /**
     * Store Category function
     * @param AddCategoryRequest $request
     * @return array
     */
    public function store(AddCategoryRequest $request)
    {
        $data = $request->only([
            'en_name', 'ar_name',
        ]);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $data['image'] = uploadFileImage($image, 'categories/images');
        }
        $data['status'] = $request['status'] == "on" ? 'active' : 'inactive';
        $item = Category::query()->create($data);
        if ($item) {
            $item->refresh();
            $item->display_name =@$item->name;
            addLog(\auth()->id(), NULL, $item, 'add', Category::class, $item->id);
            $return = ["result" => "ok", "message" => admin("Add Operation Successfully")];
        } else {
            $return = ["result" => "error", "message" => admin("Add Operation Failed")];
        }
        return $return;
    }

    /**
     * Show the edit page.
     * @param $id
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function edit($id)
    {
        $data = Category::query()->findOrFail($id);
        return view('admin.pages.categories.edit', ['data' => $data]);

    }

    /**
     * Update Category Function
     * @param UpdateCategoryRequest $request
     * @return array
     */
    public function update(UpdateCategoryRequest $request)
    {
        $data = $request->only([
            'en_name', 'ar_name',
        ]);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $data['image'] = uploadFileImage($image, 'categories/images');
        }
        $data['status'] = $request['status'] == "on" ? 'active' : 'inactive';
        $itemBefore = Category::query()->findOrFail($request->get('id'));
        $itemBefore->display_name =@$itemBefore->name;
        Category::query()->findOrFail($request->get('id'))->update($data);
        $item = Category::query()->findOrFail($request->get('id'));
        if ($item) {
            $item->refresh();
            $item->display_name =@$item->name;
            addLog(\auth()->id(), NULL, $itemBefore, 'edit', Category::class, $item->id);
            $return = ["result" => "ok", "message" => admin("Edit Operation Successfully")];
        } else {
            $return = ["result" => "error", "message" => admin("Edit Operation Failed")];
        }
        return $return;

    }

    /**
     * Delete Item
     * @param Request $request
     * @return ResponseFactory|Application|Response
     */
    public function destroy(Request $request)
    {
        $data = Category::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        $data->display_name =@$data->name;
        addLog(\auth()->id(), $data, null, 'delete', Category::class,$request->get('id'));
        if ($data->delete()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

    /**
     * Disable Item
     * @param Request $request
     * @return ResponseFactory|Application|Response
     */
    public function disable(Request $request)
    {
        $itemBefore = Category::query()->findOrFail($request->get('id'));
        $itemBefore->display_name =@$itemBefore->name;
        $data = Category::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        $data->status = 'inactive';
        if ($data->save()) {
            $data->refresh();
            $data->display_name =@$data->name;
            addLog(\auth()->id(), $itemBefore,$data, 'disable', Category::class, $data->id);
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

    /**
     * Activate Item
     * @param Request $request
     * @return ResponseFactory|Application|Response
     */
    public function activate(Request $request)
    {
        $itemBefore = Category::query()->findOrFail($request->get('id'));
        $itemBefore->display_name =@$itemBefore->name;
        $data = Category::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        $data->status = 'active';
        if ($data->save()) {
            $data->refresh();
            $data->display_name =@$data->name;
            addLog(\auth()->id(), $itemBefore,$data, 'activate', Category::class, $data->id);
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

}
