<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddPermissionRequest;
use App\Http\Requests\Admin\UpdatePermissionRequest;
use App\Models\Permission;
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

class PermissionsController extends Controller
{
    /**
     * Show the index page.
     * @return Factory|View|Application|\Illuminate\View\View
     */
    public function index()
    {
        return view('admin.pages.users.permissions.index');
    }

    /**
     * load in index page
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function load(Request $request)
    {
        $permissions = Permission::query();
        $id = $request->get('id', false);
        if ($id) {
            $permissions->where('id', $id);
        }
        $tag = $request->get('tag', false);
        if ($tag) {
            $permissions->where(function ($query) use ($tag) {
                $query->where('tag', 'like', '%' . $tag . '%');
            });
        }
        $key = $request->get('key', false);
        if ($key) {
            $permissions->where(function ($query) use ($key) {
                $query->where('key', 'like', '%' . $key . '%');
            });
        }
        $name = $request->get('name', false);
        if ($name) {
            $permissions->where(function ($query) use ($name) {
                $query->where('en_name', 'like', '%' . $name . '%')
                    ->orWhere('ar_name', 'like', '%' . $name . '%');
            });
        }
        $status = $request->get('status', false);
        if ($status) {
            $permissions->where('status', $status);
        }
        return DataTables::make($permissions)
            ->escapeColumns([])
            ->addColumn('created_at', function ($permission) {
                return Carbon::parse($permission->created_at)->toDateString();
            })
            ->addColumn('name', function ($permission) {
                return $permission->name;
            })
            ->addColumn('actions', function ($permission) {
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
        return view('admin.pages.users.permissions.add');
    }

    /**
     * Store function
     * @param AddPermissionRequest $request
     * @return array
     */
    public function store(AddPermissionRequest $request)
    {
        $data = $request->only([
            'tag', 'key','en_name', 'ar_name',
        ]);
        $data['status'] = 'active';
        $item = Permission::query()->create($data);
        if ($item) {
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
        $data = Permission::query()->findOrFail($id);
        return view('admin.pages.users.permissions.edit', ['data' => $data]);

    }

    /**
     * Update Function
     * @param UpdatePermissionRequest $request
     * @return array
     */
    public function update(UpdatePermissionRequest $request)
    {
        $data = $request->only([
            'tag', 'key','en_name', 'ar_name',
        ]);
        $data['status'] = 'active';
        Permission::query()->findOrFail($request->get('id'))->update($data);
        $item = Permission::query()->findOrFail($request->get('id'));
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
     * @return ResponseFactory|Application|Response
     */
    public function destroy(Request $request)
    {
        $data = Permission::query()->findOrFail($request->get('id'));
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
     * @return ResponseFactory|Application|Response
     */
    public function disable(Request $request)
    {
        $data = Permission::query()->findOrFail($request->get('id'));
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
     * @return ResponseFactory|Application|Response
     */
    public function activate(Request $request)
    {
        $data = Permission::query()->findOrFail($request->get('id'));
        if (!$data) return response(["msg" => "not found"], 404);
        $data->status = 'active';
        if ($data->save()) {
            return response(["msg" => "success"], 200);
        } else {
            return response(["msg" => "error"], 400);
        }
    }

}
